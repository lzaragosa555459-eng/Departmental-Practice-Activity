<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceProduct;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('order');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
    public function selectRice(Request $request, $id)
    {
        $rice = RiceProduct::findOrFail($id);
        $rices = RiceProduct::all();

        // initialize session array if not exists
        $store = session()->get('store', []);

        // add selected rice
        $store[] = $rice;

        // save back to session
        session()->put('store', $store);

        $quantity = $request->quantity;

        return view('customer.shop', compact('rice', 'rices', 'store','quantity'));
    }
}
