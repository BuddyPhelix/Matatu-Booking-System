<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\Bus;




class RouteController extends Controller
{
    public function index()
    {
       try{ $routes = Route::all();
        return view('route.index', compact('routes'));
    }catch(\Exception $e){
        return redirect()->back();
    }
    }

    public function create()
    {
       try{
        $buses = Bus::all();
        return view('route.create', compact('buses'));
       }catch(\Exception $e){
        //session
        session()->flash('error', 'Bus not found.');
        return redirect()->back();
       }
    }

    public function store(Request $request)
    {

      try{
        $data = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'start_location' => 'required',
            'end_location' => 'required',
            'distance' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:0',
            'fare' => 'required|numeric|min:0',
        ]);
        

        Route::create($data);
        //session
        session()->flash('success', 'Route created successfully.');
        return redirect()->route('route.index')->with('success', 'Route created successfully!');
      }catch(\Exception $e){
        //session
        session()->flash('error', 'Route not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
    
      }
    }

    public function edit(Route $route)
    {

      try{
        $buses = Bus::all();
        return view('route.edit', compact('route', 'buses'));
      }catch(\Exception $e){
        return redirect()->back();
      }
    }

    

    public function update(Request $request, Route $route)
    {
     try{
        
        $data = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'start_location' => 'required',
            'end_location' => 'required',
            'distance' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:0',
            'fare' => 'required|numeric|min:0',
        ]);

        $route->update($data);
        return redirect()->route('route.index')->with('success', 'Route updated successfully!');
     }catch(\Exception $e){
        //session
        session()->flash('error', 'Route not found.');
        return redirect()->back()->withErrors($e->getMessage())->withInput();
   
     }
    }

    public function destroy(Route $route)
    {
       try{
        $route->delete();
        return redirect()->route('route.index')->with('success', 'Route deleted successfully!');
       }catch(\Exception $e){
        //session
        session()->flash('error', 'Route not found.');
        return redirect()->back();
       }
    }
}
