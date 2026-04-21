<?php

namespace App\Http\Controllers;

use App\Models\RiceCategory;
use Illuminate\Http\Request;

class RiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    { 
        $categories = RiceCategory::all();
        return view('home', compact('categories'));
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
    public function show(RiceCategory $riceCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RiceCategory $riceCategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RiceCategory $riceCategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RiceCategory $riceCategory)
    {
        //
    }
}
