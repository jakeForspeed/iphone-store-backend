<?php

namespace App\Http\Controllers\api\v1\public;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkoutService)
    {

    }
    public function checkout(CheckoutRequest $request)
    {
        $user = $request->user();

        $cart = Cart::with(['items.product', 'items.variant'])
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        try {
            //code...
            if ($request->payment_method === 'cod'){
                $order = $this->checkoutService->checkout(
                    $user,
                    $cart,
                    $request->validated()
                );

                return response()->json([
                    'status' => true,
                    'message' => 'Order placed successfully (COD)',
                    'data' => [
                        'order_number' => $order->order_number,
                        'order_status' => $order->order_status,
                        'payment_status' => $order->payment_status,
                    ]
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => 'Only COD implemented for now'
            ], 400);


        } catch (\Exception $e) {
            //throw $th;

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 400);
        }

    }
}
