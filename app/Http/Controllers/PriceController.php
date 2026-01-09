<?php

namespace App\Http\Controllers;

use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prices = Price::all();
        return view('admin.price.priceList', compact('prices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.price.price');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'old_price' => 'required|numeric',
            'price' => 'required|numeric',
            'points' => 'required|string',
        ]);

        // Create a new product
        Price::create([
            'name' => $request->name,
            'old_price' => $request->old_price,
            'price' => $request->price,
            'points' => $request->points,
        ]);

        return redirect()->back()->with('success', 'Price Added successfully!');
    
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $prices = Price::findOrFail($id);
        return view('admin.price.priceEdit', compact('prices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'old_price' => 'required|numeric',
            'price' => 'required|numeric',
            'points' => 'required|string',
        ]);
    
        $prices = Price::findOrFail($id);
        $prices->update([
            'name' => $request->name,
            'old_price' => $request->old_price,
            'price' => $request->price,
            'points' => $request->points,
        ]);
    
        return redirect()->route('prices.edit', $prices->id)->with('success', 'Price updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prices = Price::findOrFail($id);
        $prices->delete();

        return redirect()->back()->with('success', 'price deleted successfully!');
    }
}
