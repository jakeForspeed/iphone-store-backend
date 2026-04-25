<?php

namespace App\Http\Controllers\api\v1\public;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * 🔹 Get Cart
     */
    public function index(Request $request)
    {
        $cart = Cart::with(['items.product', 'items.variant'])
            ->firstOrCreate([
                'user_id' => $request->user()->id
            ]);

        return response()->json([
            'status' => true,
            'data' => new CartResource($cart)
        ]);
    }

    /**
     * 🔹 Add to Cart
     */
    public function add(AddToCartRequest $request)
    {
        $user = $request->user();

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);

        // 🔥 Stock validation
        if ($variant->stock < $request->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient stock'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $item = CartItem::where('cart_id', $cart->id)
                ->where('variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            if ($item) {
                $newQty = $item->quantity + $request->quantity;

                if ($variant->stock < $newQty) {
                    throw new \Exception('Not enough stock');
                }

                $item->update([
                    'quantity' => $newQty
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $request->product_id,
                    'variant_id' => $variant->id,
                    'quantity' => $request->quantity,
                    'price' => $variant->price,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Added to cart'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * 🔹 Update Cart Item
     */
    public function update(UpdateCartItemRequest $request, CartItem $item)
    {
        // 🔐 Security check
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $variant = $item->variant;

        if ($variant->stock < $request->quantity) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient stock'
            ], 400);
        }

        $item->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cart updated'
        ]);
    }

    /**
     * 🔹 Remove Item
     */
    public function remove(CartItem $item)
    {
        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Item removed'
        ]);
    }

    /**
     * 🔹 Clear Cart
     */
    public function clear(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Cart cleared'
        ]);
    }




}
