<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Route;
use App\Models\Bus;


class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       try{
        $schedules = Schedule::with('route', 'bus')->get();
       
        return view('schedules.schedule_index', compact('schedules'));
       }catch(\Exception $e){
        // session error
        session()->flash('error', 'An error occurred while fetching schedules.');
        return redirect()->back();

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
    $routes = Route::all();
    $buses = Bus::all();
    return view('schedules.schedule_create', compact('routes', 'buses'));
}catch(\Exception $e){
    // session error
    session()->flash('error', 'An error occurred while fetching routes or buses.');
    return redirect()->back();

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
    $data = $request->validate([
        'route_id' => 'required|exists:routes,id',
        'bus_id' => 'required|exists:buses,id',
        'departure_time' => 'required|date_format:H:i',
        'arrival_time' => 'required|date_format:H:i|after:departure_time',
        'schedule_date' => 'required|date_format:Y-m-d|after_or_equal:today',
    ]);

    Schedule::create($data);

    // success session
    session()->flash('success', 'Schedule created successfully!');

    return redirect()->route('schedules.index')->with('success', 'Schedule created successfully!');

  }
  catch(\Exception $e){
    // session error
    session()->flash('error', 'An error occurred while creating the schedule.'. $e->getMessage());
  
   return redirect()->back()->withInput();
  }
}


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // not found redirect back
        return redirect()->back()->with('error', 'Schedule not found.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
{
try{
    $schedule = Schedule::findOrFail($id);
    $routes = Route::all();
    $buses = Bus::all(); // Fetch all buses to pass to the view
    // session success
    session()->flash('success', 'Schedule fetched successfully!');
    return view('schedules.schedule_edit', compact('schedule', 'routes', 'buses'));
}catch(\Exception $e){
    // session error
    session()->flash('error', 'An error occurred while fetching the schedule.' . $e->getMessage());
    // redirect back with error message
    return redirect()->back();
}
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       
        try {
        // Find the schedule by ID
        $schedule = Schedule::findOrFail($id);
    
        // Validate the request data
        $data = $request->validate([
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'schedule_date' => 'required|date_format:Y-m-d|after_or_equal:today',
        ]);
    
        // Update the schedule with the validated data
        // Update the schedule with the validated data
        $schedule->update($data);
        // session success
        session()->flash('success', 'Schedule updated successfully!');

        // Redirect back to the schedule index page
        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully!');
    } catch (\Exception $e) {
        // session error
        session()->flash('error', 'An error occurred while updating the schedule.' . $e->getMessage());
        // Redirect back with error message
        return redirect()->back()->withInput();
      
    }
}
    
     

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
   try{
    $schedule = Schedule::findOrFail($id);
    $schedule->delete();
    // session success
    session()->flash('success', 'Schedule deleted successfully!');

    return redirect()->route('schedules.index')->with('success', 'Schedule created successfully!');

   }catch(\Exception $e){
    // session error
    session()->flash('error', 'An error occurred while deleting the schedule.' . $e->getMessage());
    return redirect()->back();
   }
}

}
