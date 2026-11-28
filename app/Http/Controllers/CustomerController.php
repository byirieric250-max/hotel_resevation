<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    // Display all customers
    public function index()
    {
        $customers = Customer::with('user')->paginate(10);

        return view('customers.index', compact('customers'));
    }

    // Display the customer registration form
    public function create()
    {
        return view('customers.create');
    }

    // Register a new customer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'customer',
            ]);

            Customer::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        return redirect()->route('customers.index')
            ->with('success', 'Customer registered successfully.');
    }

    // Display one customer
    public function show(Customer $customer)
    {
        $customer->load('user');

        return view('customers.show', compact('customer'));
    }

    // Display the customer editing form
    public function edit(Customer $customer)
    {
        $customer->load('user');

        return view('customers.edit', compact('customer'));
    }

    // Update customer information
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->user_id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $customer) {
            $customer->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $customer->update([
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);
        });

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    // Delete a customer and their user account
    public function destroy(Customer $customer)
    {
        $customer->user()->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
