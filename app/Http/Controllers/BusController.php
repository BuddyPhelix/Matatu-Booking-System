<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;

class BusController extends Controller
{
    
    public function index()
    {
       try{
        $buses = Bus::all();
        return view('bus.bus_index', compact('buses'));
       }catch(\Exception $e){
        session()->flash('error', 'Bus not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
       }
    }

    public function create()
    {
       try{
        return view('bus.create');
       }catch(\Exception $e){
        session()->flash('error', 'Bus not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
       }
    }

    public function store(Request $request)
    {
       try{
        $data = $request->validate([
            'registration_number' => 'required|unique:buses',
            'bus_model' => 'required',
            'seating_capacity' => 'required|integer|min:1',
            'status' => 'required',
        ]);

        Bus::create($data);
        session()->flash('success', 'Bus created successfully!');
        return redirect()->route('bus.index')->with('success', 'Bus created successfully!');
       }catch(\Exception $e){
        session()->flash('error', 'Bus not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
       }
    }

    public function edit($bus)
{

  
 try{
    $bus = Bus::findOrFail($bus);
   
    return view('bus.edit', compact('bus'));
 }catch(\Exception $e){
    session()->flash('error', 'Bus not found.');

   return redirect()->back()->withErrors($e->getMessage())->withInput();
 }
}

    public function update(Request $request,  $bus)
    {
        try{
            $bus=Bus::findOrFail($bus);
      
        $data = $request->validate([
            'registration_number' => 'required|unique:buses,registration_number,' . $bus->id,
            'bus_model' => 'required',
            'seating_capacity' => 'required|integer|min:1',
            'status' => 'required',
        ]);

        $bus->update($data);
        return redirect()->route('bus.index')->with('success', 'Bus updated successfully!');
        }catch(\Exception $e){
            //session
            session()->flash('error', 'Bus not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    // show
    public function show($bus)
    {
    // session back
    session('success', 'Function Unavailable.');
    return redirect()->back();

    }
    public function destroy($bus)
    {
    try{
        $bus = Bus::findOrFail($bus);
        $bus->delete();
        session()->flash('success', 'Bus deleted successfully!');
        return redirect()->route('bus.index')->with('success', 'Bus deleted successfully!');
    }catch(\Exception $e){
        session()->flash('error', 'Bus not found.');
        return redirect()->back();
    }
    }
    
}
