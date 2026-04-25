<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService {

    public function checkout($user, $cart, $data)
    {
        DB::beginTransaction();

        try {
            //code...

            // 🔒 Validate stock first
            foreach ($cart->items as $item) {
                $variant = ProductVariant::where('id', $item->variant_id)
                    ->lockForUpdate()
                    ->first();

                if ($variant->stock < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$item->product->name}");
                }
            }


            // 🧾 Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'COD-' . strtoupper(Str::random(8)),
                'total_amount' => $cart->total,

                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'order_status' => 'pending',

                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
            ]);

            // 📦 Create order items + deduct stock
            foreach ($cart->items as $item) {

                $variant = ProductVariant::where('id', $item->variant_id)
                    ->lockForUpdate()
                    ->first();

                $variant->decrement('stock', $item->quantity);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'variant_details' =>
                        ($item->variant->storage ?? '') . ' ' . ($item->variant->color ?? ''),
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity,
                ]);
            }

            // 🧹 Clear cart
            $cart->items()->delete();

            DB::commit();

            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

}
