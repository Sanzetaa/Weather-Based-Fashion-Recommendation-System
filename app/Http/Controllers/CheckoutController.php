<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\ShippingSetting;

class CheckoutController extends Controller
{
    /**
     * Show checkout form
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to checkout.');
        }

        $items = CartItem::where('user_id', auth()->id())->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        
        // Get shipping cost settings
        $settings = ShippingSetting::whereIn('key', ['inside_valley_cost', 'outside_valley_cost'])->get()->pluck('value', 'key');
        
        $insideCost = $settings['inside_valley_cost'] ?? 100;
        $outsideCost = $settings['outside_valley_cost'] ?? 200;
        
        $locationType = auth()->user()->location_type ?? 'inside_valley';
        $shippingCost = $locationType === 'inside_valley' ? $insideCost : $outsideCost;
        
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact('items', 'subtotal', 'shippingCost', 'total', 'locationType', 'insideCost', 'outsideCost'));
    }

    /**
     * Place order
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string',
            'city' => 'required|string',
            'zip_code' => 'required|string',
            'country' => 'required|string',
            'payment_method' => 'required|string',
            'location_type' => 'required|in:inside_valley,outside_valley'
        ]);

        $items = CartItem::where('user_id', auth()->id())->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        $shippingCost = ShippingSetting::where('key', $validated['location_type'] . '_cost')->first()->value ?? 0;
        $total = $subtotal + $shippingCost;

        try {
            DB::beginTransaction();

            // Update user's default location type and address if they changed it
            $user = auth()->user();
            $user->update([
                'location_type' => $validated['location_type'],
                'address' => $validated['shipping_address']
            ]);

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'status' => 'initiated',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => 0,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'shipping_address' => $validated['shipping_address'],
                'location_type' => $validated['location_type'],
                'city' => $validated['city'],
                'zip_code' => $validated['zip_code'],
                'country' => $validated['country'],
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'subtotal' => $item->product->price * $item->quantity,
                    'size' => $item->size,
                ]);

                // Reduce stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Clear Cart
            CartItem::where('user_id', auth()->id())->delete();

            DB::commit();

            if ($validated['payment_method'] === 'esewa') {
                return redirect()->route('payment.esewa', $order->id);
            }

            return redirect()->route('home')->with('success', 'Order #' . $order->order_number . ' placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }
}
