<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    public function index()
    {
        $cart     = $this->getCart();
        $total    = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if (! $product->is_active || ! $product->isInStock()) {
            return back()->with('error', 'Product is not available.');
        }

        $qty  = max(1, (int) $request->input('quantity', 1));
        $cart = $this->getCart();
        $id   = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = min(
                $cart[$id]['quantity'] + $qty,
                $product->stock
            );
        } else {
            $cart[$id] = [
                'id'       => $product->id,
                'name'     => $product->name,
                'price'    => $product->price,
                'image'    => $product->image,
                'quantity' => $qty,
                'stock'    => $product->stock,
            ];
        }

        $this->saveCart($cart);

        return back()->with('success', "{$product->name} added to cart!");
    }

    public function update(Request $request, int $productId)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:100']);

        $cart = $this->getCart();

        if (! isset($cart[$productId])) {
            return back()->with('error', 'Item not found in cart.');
        }

        $product = Product::find($productId);
        $maxQty  = $product ? $product->stock : 100;

        $cart[$productId]['quantity'] = min($request->quantity, $maxQty);
        $this->saveCart($cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(int $productId)
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->saveCart($cart);

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }
}