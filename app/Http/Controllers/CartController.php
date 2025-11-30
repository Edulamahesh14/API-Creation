<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    // Add product to cart
   public function addProduct(Request $request)
{
    // Validate input
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity'   => 'required|integer|min:1',
    ]);

    $user = auth('api')->user();

    // Get or create an open cart for the user
    $cart = Cart::firstOrCreate(
        ['user_id' => $user->id, 'status' => 'open'],
        ['total_amount' => 0]
    );

    // Check if product already exists in cart
    $cartItem = $cart->items()->where('product_id', $request->product_id)->first();

    if ($cartItem) {
        // Increment quantity
        $cartItem->quantity += $request->quantity;
        $cartItem->save();
    } else {
        // Add new product to cart
        $cart->items()->create([
            'product_id' => $request->product_id,
            'quantity'   => $request->quantity,
            'user_id'    => $user->id,   // FIXED
        ]);
    }

    // Update total amount
    $cart->total_amount = $cart->items()
        ->join('products', 'cart_items.product_id', '=', 'products.id')
        ->sum(\DB::raw('products.price * cart_items.quantity'));

    $cart->save();

    return response()->json([
        'message' => 'Product added to cart successfully',
        'cart' => $cart->load('items.product')
    ]);
}

}
