<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;

class AdminDiscountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       try{
            $discounts = Discount::all();
            return view('admin.discounts.index', compact('discounts'));
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to fetch discounts: ' . $e->getMessage());
       }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try{
            return view('admin.discounts.create');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to load create discount form: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
                'percentage' => 'required|numeric|min:0|max:100',
              
            ]);

            Discount::create($request->all());

            return redirect()->route('discounts.index')->with('success', 'Discount created successfully.');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to create discount: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function show(Discount $discount)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function edit(Discount $discount)
    {
        try{
            return view('admin.discounts.edit', compact('discount'));
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to load edit discount form: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Discount $discount)
    {
        try{
            $request->validate([
                'name' => 'required|string|max:255',
                'percentage' => 'required|numeric|min:0|max:100',
            ]);

            $discount->update($request->all());

            return redirect()->route('discounts.index')->with('success', 'Discount updated successfully.');
        }catch(\Exception $e){  
            return redirect()->back()->with('error', 'Failed to update discount: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Discount  $discount
     * @return \Illuminate\Http\Response
     */
    public function destroy(Discount $discount)
    {
        try{
            $discount->delete();

            return redirect()->route('discounts.index')->with('success', 'Discount deleted successfully.');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Failed to delete discount: ' . $e->getMessage());
        }   
    }
}
