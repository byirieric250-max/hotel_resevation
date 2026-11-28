<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Furniture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Display all orders for administrators
    public function index()
    {
        $orders = Order::with(['customer.user', 'furniture'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Display orders belonging to the logged-in customer
    public function myOrders()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            abort(403, 'Customer account not found.');
        }

        $orders = Order::with(['customer.user', 'furniture'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    // Display the order registration form
    public function create()
    {
        $customers = Customer::with('user')->get();
        $furniture = Furniture::all();

        return view('orders.create', compact('customers', 'furniture'));
    }

    // Save a new order
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'furniture_id' => 'required|exists:furniture,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $furniture = Furniture::findOrFail($validated['furniture_id']);

            if ($furniture->quantity < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Not enough furniture available in stock.',
                ]);
            }

            $totalPrice = $furniture->price * $validated['quantity'];

            Order::create([
                'customer_id' => $validated['customer_id'],
                'furniture_id' => $validated['furniture_id'],
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            $furniture->decrement('quantity', $validated['quantity']);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order placed successfully.');
    }

    // Display one order
    public function show(Order $order)
    {
        $order->load(['customer.user', 'furniture']);

        return view('orders.show', compact('order'));
    }

    // Update order status
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order status updated successfully.');
    }

    // Delete an order
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}
