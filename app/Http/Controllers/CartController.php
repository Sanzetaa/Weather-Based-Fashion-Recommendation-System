<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\ShippingSetting;

class CartController extends Controller
{
    /**
     * Show cart items
     */
    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    /**
     * Add item to cart
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|in:S,M,L,XL'
        ]);
        
        // Admins should not add products to cart
        if (auth()->check() && auth()->user()->is_admin) {
            return redirect()->back()->with('error', 'Administrators cannot add products to the shopping cart.');
        }

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        $size = $request->input('size', 'M');
        
        $cartItem = CartItem::where('product_id', $productId)
            ->where('user_id', auth()->id())
            ->where('size', $size)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => $quantity,
                'size' => $size
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    /**
     * Update cart item quantity
     */
    public function updateQuantity(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // Security check
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Cart updated!');
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $cartItem)
    {
        // Security check
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();
        return redirect()->back()->with('success', 'Item removed from cart');
    }
}
