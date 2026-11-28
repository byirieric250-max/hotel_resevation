<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Furniture;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    // Display the logged-in customer's cart
    public function index()
    {
        $customer = Auth::user()->customer;

        $cartItems = Cart::with('furniture')
            ->where('customer_id', $customer->id)
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->furniture->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    // Add furniture to the cart
    public function store(Request $request)
    {
        $validated = $request->validate([
            'furniture_id' => 'required|exists:furniture,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $customer = Auth::user()->customer;

        $furniture = Furniture::findOrFail($validated['furniture_id']);

        $cartItem = Cart::where('customer_id', $customer->id)
            ->where('furniture_id', $furniture->id)
            ->first();

        $newQuantity = $validated['quantity'];

        if ($cartItem) {
            $newQuantity += $cartItem->quantity;
        }

        if ($newQuantity > $furniture->quantity) {
            return back()->withErrors([
                'quantity' => 'The requested quantity is greater than available stock.',
            ]);
        }

        Cart::updateOrCreate(
            [
                'customer_id' => $customer->id,
                'furniture_id' => $furniture->id,
            ],
            [
                'quantity' => $newQuantity,
            ]
        );

        return redirect()->route('cart.index')
            ->with('success', 'Furniture added to cart successfully.');
    }

    // Update cart item quantity
    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $customer = Auth::user()->customer;

        if ($cart->customer_id !== $customer->id) {
            abort(403);
        }

        if ($validated['quantity'] > $cart->furniture->quantity) {
            return back()->withErrors([
                'quantity' => 'The requested quantity is greater than available stock.',
            ]);
        }

        $cart->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart quantity updated successfully.');
    }

    // Remove an item from the cart
    public function destroy(Cart $cart)
    {
        $customer = Auth::user()->customer;

        if ($cart->customer_id !== $customer->id) {
            abort(403);
        }

        $cart->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Furniture removed from cart successfully.');
    }

    // Convert the customer's cart into orders
    public function checkout()
    {
        $customer = Auth::user()->customer;

        if (!$customer) {
            abort(403, 'Customer account not found.');
        }

        DB::transaction(function () use ($customer) {

            // Retrieve and lock the customer's cart items
            $cartItems = Cart::where('customer_id', $customer->id)
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            foreach ($cartItems as $item) {

                // Lock furniture records to prevent stock conflicts
                $furniture = Furniture::where('id', $item->furniture_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Check available stock
                if ($item->quantity > $furniture->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Not enough stock available for '
                            . $furniture->name . '. Available quantity: '
                            . $furniture->quantity . '.',
                    ]);
                }

                // Calculate the order total
                $totalPrice = $furniture->price * $item->quantity;

                // Create the customer's order
                Order::create([
                    'customer_id' => $customer->id,
                    'furniture_id' => $furniture->id,
                    'quantity' => $item->quantity,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                // Reduce available furniture stock
                $furniture->decrement('quantity', $item->quantity);
            }

            // Clear the cart after all orders are created
            Cart::where('customer_id', $customer->id)->delete();
        });

        return redirect()->route('furniture.index')
            ->with('success', 'Your order has been placed successfully!');
    }
}
