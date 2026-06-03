<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function cart()
    {

        $cart = Cart::where('user_id', auth()->user()->id)
            ->with('items', 'items.product')
            ->first();
        // return $cart;

        return view('pages.cart', compact('cart'));
    }

    public function addToCart($productId)
    {

        $product = Product::where('uuid', $productId)->first();

        $cart = Cart::where('user_id', auth()->user()->id)->first();
        if (!$cart) {
            $cart = Cart::create(['user_id' => auth()->user()->id]);
        }

        $isProductInCart = CartItem::where([
            'cart_id' => $cart->id,
            'product_id' => $product->id
        ])->first();

        if ($isProductInCart) {
            $isProductInCart->quantity += 1;
            $isProductInCart->save();
        } else {
            CartItem::create(
                [
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => 1
                ]
            );
        }
        return redirect()->back()->with(['message' => "Product Addedd To Cart"]);
    }
    public function checkout()
    {
        $user = Auth::user(); //Get Logged In User
        $cart = Cart::where('user_id', $user->id)->with('items', 'items.product')->first();
        if (!$cart) {
            abort(404);
        } elseif ($cart && empty($cart->items)) {
            abort(404);
        }

        $orderNumber = 'ORD-' . random_int(100000000, 999999999);
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => $orderNumber
        ]);

        $subTotal = 0;
        if ($order) {
            foreach ($cart->items as $cartItem) {
                $rowTotal = floatval($cartItem->product->price ?? 0) * intval($cartItem->quantity ?? 0);
                $subTotal = $subTotal + $rowTotal;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity
                ]);
            }

            $order->amount = $subTotal;
            $order->save();
            CartItem::where('cart_id', $cart->id)->delete();
            return redirect()->back()->with('message', 'Order Create Successfully');
        }
        return redirect()->back()->with('message', 'Failed to create order');
    }


    public function MyOrders()
    {
        $user = Auth::user(); //Get Logged In User
        $orders = Order::where('user_id', $user->id)->get();
        // return $orders;
    }
}
