<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('checkout.index', compact('cart', 'total'));
    }

    public function initiate(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Create a pending order
        $order = Order::create([
            'user_id'          => auth()->id(),
            'total_amount'     => $total,
            'status'           => Order::STATUS_PENDING,
            'payment_status'   => 'unpaid',
            'shipping_name'    => $request->name,
            'shipping_email'   => $request->email,
            'shipping_phone'   => $request->phone,
            'shipping_address' => $request->address,
            'notes'            => $request->notes,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'quantity'     => $item['quantity'],
                'unit_price'   => $item['price'],
                'subtotal'     => $item['price'] * $item['quantity'],
            ]);
        }

        // Initiate Paystack payment (amount in kobo)
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type'  => 'application/json',
        ])->post(config('services.paystack.payment_url') . '/transaction/initialize', [
            'email'      => $request->email,
            'amount'     => (int) ($total * 100),
            'reference'  => 'ORDER-' . $order->id . '-' . time(),
            'callback_url' => route('checkout.callback'),
            'metadata'   => [
                'order_id'   => $order->id,
                'cart_items' => count($cart),
            ],
        ]);

        if (! $response->successful() || ! $response->json('status')) {
            $order->delete();
            Log::error('Paystack init failed', $response->json());
            return back()->with('error', 'Payment initiation failed. Please try again.');
        }

        $data      = $response->json('data');
        $reference = $data['reference'];

        $order->update(['payment_reference' => $reference]);

        return redirect($data['authorization_url']);
    }

    public function callback(Request $request)
    {
        $reference = $request->reference;

        if (! $reference) {
            return redirect()->route('home')->with('error', 'Invalid payment reference.');
        }

        // Verify payment with Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get(config('services.paystack.payment_url') . '/transaction/verify/' . $reference);

        if (! $response->successful() || ! $response->json('status')) {
            return redirect()->route('home')->with('error', 'Payment verification failed.');
        }

        $data  = $response->json('data');
        $order = Order::where('payment_reference', $reference)->first();

        if (! $order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        if ($data['status'] === 'success') {
            $order->update([
                'status'         => Order::STATUS_PAID,
                'payment_status' => 'paid',
            ]);

            // Deduct stock
            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)
                    ->decrement('stock', $item->quantity);
            }

            // Clear cart
            session()->forget('cart');

            return redirect()->route('checkout.success', $order)
                ->with('success', 'Payment successful! Your order has been placed.');
        }

        $order->update(['status' => Order::STATUS_CANCELLED, 'payment_status' => 'failed']);
        return redirect()->route('cart.index')->with('error', 'Payment was not successful. Please try again.');
    }

    public function success(Order $order)
    {
        // Only the owner can view
        abort_if($order->user_id !== auth()->id(), 403);
        return view('checkout.success', compact('order'));
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()->latest()->paginate(10);
        return view('checkout.my-orders', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $order->load('items.product');
        return view('checkout.order-detail', compact('order'));
    }
}