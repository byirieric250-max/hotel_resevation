<?php

namespace App\Http\Controllers;

use App\Models\Furniture;
use Illuminate\Http\Request;

class FurnitureController extends Controller
{
    // Display and search furniture
    public function index(Request $request)
    {
        $search = $request->input('search');

        $furniture = Furniture::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('furniture.index', compact('furniture', 'search'));
    }

    // Display the furniture registration form
    public function create()
    {
        return view('furniture.create');
    }

    // Save new furniture
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        Furniture::create($validated);

        return redirect()->route('furniture.index')
            ->with('success', 'Furniture registered successfully.');
    }

    // Display one furniture record
    public function show(Furniture $furniture)
    {
        return view('furniture.show', compact('furniture'));
    }

    // Display the furniture editing form
    public function edit(Furniture $furniture)
    {
        return view('furniture.edit', compact('furniture'));
    }

    // Update furniture
    public function update(Request $request, Furniture $furniture)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $furniture->update($validated);

        return redirect()->route('furniture.index')
            ->with('success', 'Furniture updated successfully.');
    }

    // Delete furniture
    public function destroy(Furniture $furniture)
    {
        $furniture->delete();

        return redirect()->route('furniture.index')
            ->with('success', 'Furniture deleted successfully.');
    }
}
