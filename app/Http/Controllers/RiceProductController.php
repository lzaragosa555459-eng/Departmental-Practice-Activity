<?php

namespace App\Http\Controllers;

use App\Models\RiceProduct;
use Illuminate\Http\Request;

class RiceProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    { 
        $rices = RiceProduct::all();
        return view('home', compact('rices'));
    }  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rice.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rice_name' => 'required',
            'price_per_kilo' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
        ]);

        RiceProduct::create($request->all());

        return redirect()->route('rice.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(RiceProduct $riceProduct)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rice = RiceProduct::findOrFail($id);
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, $id)
    {
        $rice = RiceProduct::findOrFail($id);

        $rice->update([
            'rice_name' => $request->rice_name,
            'price_per_kilo' => $request->price_per_kilo,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
        ]);

        return redirect()->route('rice.index');
    }

    /**
     * Remove the specified resource from storage.
        */
    public function destroy($id)
    {
        $rice = RiceProduct::findOrFail($id);
        $rice->delete();

        return redirect()->route('rice.index');
    }
    public function shop()
    {
        $rices = RiceProduct::all();
        $store = [];
        return view('customer.shop', compact('rices', 'store'));
    }
}
