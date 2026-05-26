<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@shop.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'phone'    => '08012345678',
            'address'  => '1 Admin Street, Lagos',
        ]);

        // Demo customer
        User::create([
            'name'     => 'John Doe',
            'email'    => 'customer@shop.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'phone'    => '08087654321',
            'address'  => '5 Customer Ave, Abuja',
        ]);

        // Sample products
        $products = [
            [
                'name'        => 'Nike Air Force 1',
                'slug'        => 'nike-air-force-1',
                'description' => 'Classic Nike Air Force 1 sneakers. Timeless style, all-day comfort. Available in multiple sizes. Premium leather upper with Air cushioning.',
                'price'       => 45000.00,
                'stock'       => 25,
                'category'    => 'Footwear',
            ],
            [
                'name'        => 'Adidas Samba OG',
                'slug'        => 'adidas-samba-og',
                'description' => 'Iconic Adidas Samba in classic colourway. Suede upper, gum sole. A streetwear staple reimagined.',
                'price'       => 38000.00,
                'stock'       => 15,
                'category'    => 'Footwear',
            ],
            [
                'name'        => 'Samsung Galaxy S24',
                'slug'        => 'samsung-galaxy-s24',
                'description' => '6.1-inch Dynamic AMOLED, Snapdragon 8 Gen 3, 50MP triple camera, 4000mAh battery. One year warranty.',
                'price'       => 620000.00,
                'stock'       => 10,
                'category'    => 'Electronics',
            ],
            [
                'name'        => 'Apple AirPods Pro 2',
                'slug'        => 'apple-airpods-pro-2',
                'description' => 'Active noise cancellation, Transparency mode, Adaptive Audio. Up to 30hrs battery with case.',
                'price'       => 180000.00,
                'stock'       => 20,
                'category'    => 'Electronics',
            ],
            [
                'name'        => 'Men\'s Polo Shirt',
                'slug'        => 'mens-polo-shirt',
                'description' => '100% premium cotton polo shirt. Available in navy, white, and olive. Perfect for casual and semi-formal wear.',
                'price'       => 12500.00,
                'stock'       => 50,
                'category'    => 'Clothing',
            ],
            [
                'name'        => 'Women\'s Ankara Dress',
                'slug'        => 'womens-ankara-dress',
                'description' => 'Vibrant Ankara print midi dress. 100% African wax print fabric. Fully lined with back zip. Sizes S-XL.',
                'price'       => 18000.00,
                'stock'       => 30,
                'category'    => 'Clothing',
            ],
            [
                'name'        => 'JBL Flip 6 Speaker',
                'slug'        => 'jbl-flip-6',
                'description' => 'Portable waterproof Bluetooth speaker. 12 hours battery, powerful sound with deep bass. IP67 rated.',
                'price'       => 65000.00,
                'stock'       => 12,
                'category'    => 'Electronics',
            ],
            [
                'name'        => 'Leather Tote Bag',
                'slug'        => 'leather-tote-bag',
                'description' => 'Premium genuine leather tote bag. Spacious interior with multiple pockets. Adjustable strap. Perfect for work or travel.',
                'price'       => 35000.00,
                'stock'       => 8,
                'category'    => 'Bags',
            ],
            [
                'name'        => 'Coffee French Press',
                'slug'        => 'coffee-french-press',
                'description' => 'Bodum 8-cup French Press. Borosilicate glass, stainless steel frame. Brew rich, full-bodied coffee at home.',
                'price'       => 9500.00,
                'stock'       => 40,
                'category'    => 'Home & Kitchen',
            ],
            [
                'name'        => 'Yoga Mat Premium',
                'slug'        => 'yoga-mat-premium',
                'description' => '6mm thick non-slip yoga mat. Eco-friendly TPE material. Includes carrying strap. 183cm x 61cm.',
                'price'       => 14000.00,
                'stock'       => 35,
                'category'    => 'Sports',
            ],
            [
                'name'        => 'Wireless Mouse Logitech',
                'slug'        => 'wireless-mouse-logitech',
                'description' => 'Logitech M510 wireless mouse. Comfort grip design, 2.4GHz wireless, 2-year battery life.',
                'price'       => 22000.00,
                'stock'       => 28,
                'category'    => 'Electronics',
            ],
            [
                'name'        => 'Stainless Steel Water Bottle',
                'slug'        => 'stainless-steel-water-bottle',
                'description' => '1L insulated stainless steel water bottle. Keeps cold 24hrs, hot 12hrs. BPA-free, leakproof lid.',
                'price'       => 6500.00,
                'stock'       => 60,
                'category'    => 'Sports',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}