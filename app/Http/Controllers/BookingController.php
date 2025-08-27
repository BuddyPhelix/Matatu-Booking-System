<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Discount;
use App\Models\Route;
use App\Models\PaymentMethod;
use App\Models\SeatReservation;
use App\Models\Passenger;
use App\Models\Schedule;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;




class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function selectSeats(Request $request)
    {
          try{ 
            
            $pickupLocation = $request->input('pickup_location');
            $destination = $request->input('destination');
            $scheduledTime = $request->input('scheduled_time');
           
            session([
                'pickup_location' => $pickupLocation,
                'destination' => $destination,
                'scheduled_time' => $scheduledTime,
            ]);
            // Retrieve available buses based on the pickup location, destination, and scheduled time
            
       


            $availableBus = Bus::where('status', 'active')
              ->with('route')
              ->whereHas('schedules.route', function ($query) use ($pickupLocation, $destination) {
            $query->where('start_location', $pickupLocation)
                ->where('end_location', $destination);
            })->first();
           

       
        if (!$availableBus) {
            return redirect()->back()->with('error', 'No available buses found for the selected route and time.');
        }
     
     
            // Retrieve the route for the available bus
$route=Route::where('bus_id', $availableBus->id)->first();
if(!$route){
    return redirect()->back()->with('error', 'No route found for the selected bus.');
}

            return view('bookings.select_seats', [
             'availableBus' => $availableBus,
             'pickupLocation' => $pickupLocation,
             'destination' => $destination,
             'scheduledTime' => $scheduledTime,
             'route' => $route,
            ]);}
            catch (\Exception $e) {
               
              
            //    session error
            session()->flash('error', 'Failed to retrieve available buses. Error: '.$e->getMessage());
             
                return redirect()->back()->with('error', 'Failed to retrieve available buses. ');
           
            }
    }
    // {pickupLocation}/{destination}

    public function seatSelection(Request $request, $busId, $scheduledTime, $pickupLocation, $destination)
    {
    

       
       
   try{
     //    find the bus by ID
     $bus = Bus::find($busId);
      
           
     return view('bookings.seat_selection', [
         'bus' => $bus,
         'pickupLocation' => $pickupLocation,
         'destination' => $destination,
         'scheduledTime' => $scheduledTime,
     ]);
   }catch(\Exception $e){
       
       // session error
       session()->flash('error', 'Failed to retrieve bus details. Error: '.$e->getMessage());
       return redirect()->back()->withInput();
    }
}
    
    
    
    
    
    public function  enterDetails(Request $request)
    {
      
     
         // Retrieve the necessary data from the session or input
         $busId = $request->input('busId');
         $scheduledTime = $request->input('scheduled_time');
         $selectedSeatNumber = $request->input('seat_number');
         $pickupLocation = $request->input('pickup_location');
         $destination = $request->input('destination');

         

         session([
             'bus_id' => $busId,
             'scheduled_time' => $scheduledTime,
             'seat_number' => $selectedSeatNumber,
         ]);
    
          // Check if seat_number is stored in the session
         
         $bus = Bus::find($busId);
       
         // You can also perform any necessary database queries here
         // For example, retrieve the bus information based on $busId

         // Render the enter_details view with the retrieved data
         return view ('bookings.enter_details', [
             'busId' => $busId,
             'bus' => $bus,
             'scheduledTime' => $scheduledTime,
             'selectedSeatNumber' => $selectedSeatNumber,
             'pickupLocation' => $pickupLocation,
             'destination' => $destination,
             // You can pass other data here if needed
         ]);
    }
    

 public function submitDetails(Request $request)
{
   
   
    // Validate the input fields
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'contact_no' => 'required|string',
    ]);

    // Retrieve session data
    $busId = $request->input('bus_id');
    $scheduledTime = $request->input('scheduled_time');
    $selectedSeatNumber = $request->input('seat_number');
    
    $pickupLocation = $request->input('pickup_location');
    $destination = $request->input('destination');

    // Create a new Passenger record
    $passenger = new Passenger([
        'name' => $request->input('name'),
        'email' => $request->input('email'),
        'contact_no' => $request->input('contact_no'),
        'passenger_id' => $request->user()->id,
        'user_id' => Auth::id(), // Assuming you have a user_id field in the passengers table
        // Set other attributes here
    ]);
    $passenger->save();

    $schedule = Schedule::where('bus_id', $busId)->first();
    $firstSeat = (int) explode(',', $selectedSeatNumber)[0];

try{
        // Create a new Booking record
        $booking = new Booking([
            'passenger_id' => $passenger->id, // Assuming 'id' is the primary key of the Passenger model
            'schedule_id'=> $schedule->id,
            'bus_id' => $busId,
            'user_id'=> Auth::id(), // Assuming you have a user_id field in the bookings table
            'pickup_location' => $pickupLocation,
            'destination' => $destination,
            'scheduled_time' => $scheduledTime,
          
            'status' => 'Approved',
            'route_id'=> $schedule->route_id,
            'seat_number'=>    $firstSeat,
        ]);
      
        $booking->save();
}catch(\Exception $e){
    
    // session error
    session()->flash('error', 'Failed to create booking. Error: '.$e->getMessage());
return redirect()->back()->withInput();
}
   
try{
    
    // Create a new SeatReservation record
    $seatReservation = new SeatReservation([
       'user_id'=>Auth::user()->id,
        'passenger_id' => $passenger->id, // Assuming 'id' is the primary key of the Passenger model
       
        'booking_id' => $booking->id,
        'bus_id' => $busId,
        'seat_number' => $firstSeat,
        // Set other attributes here
    ]);
    $seatReservation->save();
}catch(\Exception $e){
  
    // session error
    session()->flash('error', 'Failed to create seat reservation. Error: '.$e->getMessage());
   return redirect()->back()->withInput();
}

    // Redirect to a confirmation page or any other desired page
    // return redirect(url('bookings/payment/' . $booking->id));
  $discounts=Discount::all();
    return redirect()->route('bookings.payment', [
        'booking_id' => $booking->id,
        'route_id'=>$schedule->route_id,
        'pickup_location' => $pickupLocation,
        'destination' => $destination,
        'scheduled_time' => $scheduledTime,
        'selected_seat_number' => $selectedSeatNumber,
        'discounts' => $discounts, // Pass the discounts to the view
    ])->with('success', 'Booking created successfully!');


}

public function payment(Request $request,$booking_id)
{

    try{

        // $paymentMethods = PaymentMethod::where('user_id', Auth::id())->get();
    // Log::info($paymentMethods);
    // // Retrieve pickup location and destination from session
    $pickupLocation = $request->query('pickup_location');
    $scheduled_time = $request->query('scheduled_time');
    $selectedSeatNumber = $request->query('selected_seat_number');
    $destination = $request->query('destination');
    $route_id=$request->query('route_id');
    // $booking_id = $request->query('booking_id');

    // Retrieve the booking record
    $booking = Booking::findOrFail($booking_id);

    // Retrieve other related data
    $passenger = Passenger::findOrFail($booking->passenger_id);
    $bus = Bus::findOrFail($booking->bus_id);

    // Calculate fare and other necessary data
    // Retrieve fare from the corresponding route
    $route = Route::findOrFail($route_id);
    $fare = $route->fare;
    //all discoun
    $discounts=Discount::all(); 

    // Get payment methods for the user
    $paymentMethods = PaymentMethod::where('user_id', Auth::id())->get();

    return view('bookings.payment', [
        'passenger' => $passenger,
        'bus' => $bus,
        'scheduledTime' => $booking->scheduled_time,
        'selectedSeatNumber' => $selectedSeatNumber,
        'fare' => $fare,
        'booking' => $booking,
        'discounts' => $discounts, // Pass the discounts to the view
        'paymentMethods' => $paymentMethods, // Pass the payment methods to the view
    ]);

    }catch(\Exception $e){
//   session
    session()->flash('error', 'Failed to retrieve payment details. Error: '.$e->getMessage());
        return redirect()->back()->withInput();
    }
}

public function storePayment(Request $request, $booking_id)
{
    // Retrieve the booking record
    $booking = Booking::findOrFail($booking_id);

    // Retrieve other related data
    $passenger = Passenger::findOrFail($booking->passenger_id);
    $bus = Bus::findOrFail($booking->bus_id);

    // Retrieve the fare amount from the route
    $pickupLocation = session('pickup_location');
    $destination = session('destination');
    $route = Route::where('start_location', $pickupLocation)
         ->where('end_location', $destination)
         ->firstOrFail();
    $fare = $route->fare;

    // Retrieve the passenger ID from the booking record
    $passenger_id = $booking->passenger_id;

    // Log payment details for debugging
    Log::info('Payment details:', [
        'booking_id' => $booking_id,
        'passenger_id' => $passenger_id,
        'fare' => $fare,
        'payment_method' => 'PayPal',
        'status' => $request->input('paypal_status'), // Assuming the payment status is passed from PayPal
        'payment_date' => now(), // Assuming the payment is made instantly
    ]);

    // Store the payment
    $payment = new Payment([
        'booking_id' => $booking_id,
        'passenger_id' => $passenger_id,
        'amount' => $fare,
        'payment_method' => 'PayPal',
        'status' => 'Paid', // Assuming the payment status is passed from PayPal
        'payment_date' => now(), // Assuming the payment is made instantly
    ]);
    $payment->save();
   // Store the fare value in the session
    session(['fare' => $fare]);

    // Flash success message
    session()->flash('success', 'Payment successful! Your booking is confirmed.');
  

    // Redirect to the confirmation page
    return redirect()->route('bookings.confirmation', [
        'booking_id' => $booking_id,
        'passenger' => $passenger,
        'bus' => $bus,
        'scheduledTime' => $booking->scheduled_time,
        'selectedSeatNumber' => session('seat_number'),
        'fare' => $fare,
        'paymentMethod' => 'PayPal', // You can modify this based on your logic
        'paymentDate' => now(), // You can modify this based on your logic
    ]);
}

    public function confirmation(Request $request,$booking_id)
{

   
    // Retrieve necessary data from the database
    $booking = Booking::findOrFail($booking_id);
    $selectedSeatNumber = $request->input('selectedSeatNumber');
    $passenger = Passenger::findOrFail($request->input('passenger'));
    $bus = Bus::findOrFail($request->input('bus'));
    // Retrieve the fare value from the session
$fare =$request->input('fare');

    // $fare = $booking->calculateFare();
    // You can add more logic here if needed

    return view('bookings.confirmation', [
        'booking' => $booking,
        'passenger' => $passenger,
        'bus' => $bus,
        'scheduledTime' => $booking->scheduled_time,
        'selectedSeatNumber' => $selectedSeatNumber, // Make sure to get the seat number from where it's stored
        'fare' => $fare, // Retrieve fare based on your logic
        'discount'=>$request->input('discount'),
        'paymentMethod' => $request->input('paymentMethod'), // You can modify this based on your logic
        'paymentDate' => now(), // You can modify this based on your logic
    ]);
    

    
}
public function bookingHistory()
{
try{
        // Get the ID of the logged-in user
        $userId = Auth::id();
        // user email
        $useremail = Auth::user()->email;

        // Find the Passenger based on the user_id
        $passenger = Passenger::where('user_id', $userId)->first();
   
        // Check if the passenger exists
        if (!$passenger) {
        //    session error
            session()->flash('error', 'Passenger not found.');
            return redirect()->back()->with('error', 'Passenger not found.');
        }
    
        // Retrieve the booking history for the passenger
        // $bookings = Booking::findOrFail($passenger->id)->orderByDesc('created_at')->get();
        $bookings = Booking::where('user_id', $userId)
    ->whereHas('passenger', function ($query) {
        $query->where('user_id', Auth::id());
    })
    ->orderByDesc('created_at')
    ->get();
    

        // Check if any bookings were found
        if ($bookings->isEmpty()) {
        //   session error
            session()->flash('error', 'No booking history found.');
            return redirect()->back()->with('error', 'No booking history found.');
        }
    
       
        // Pass the $bookings variable to the view
        return view('booking_history', compact('bookings'));
}catch (\Exception $e) {

    // Handle any exceptions here
    return redirect()->back()->with('error', 'Failed to retrieve booking history. Error: '.$e->getMessage());
}
}
public function cancel($booking_id)
    {
        try {
            // $booking=Booking::findOrFail($booking_id);
            // Find the booking with the passenger relationship
            $booking = Booking::with('passenger')->find($booking_id);

            // Check if the booking exists
            if (!$booking) {
                return redirect()->back()->with('error', 'Booking not found.');
            }
           

            // Check if the logged-in user owns the booking
            if ($booking->passenger && $booking->passenger->user_id !== Auth::id()) {
            //   error session
                session()->flash('error', 'You are not authorized to cancel this booking.');
                return redirect()->back()->with('error', 'You are not authorized to cancel this booking.');
            }

            // Update the booking status to "Cancelled"
            $booking->status = 'Cancelled';
            $booking->save();

            // If update was successful, redirect back with a success message
            return redirect()->route('booking.history')->with('success', 'Booking has been cancelled successfully.');
        } catch (\Exception $e) {
            // Handle any exceptions here
            return redirect()->route('booking.history')->with('error', 'Failed to cancel booking. Error: '.$e->getMessage());
        }
    }
    public function rebook($booking_id)
{
    // Find the booking by ID
    $booking = Booking::find($booking_id);

    // Check if the booking exists
    if (!$booking) {
        return redirect()->back()->with('error', 'Booking not found.');
    }

    // Check if the booking is cancelled
    if ($booking->status !== 'Cancelled') {
        return redirect()->back()->with('error', 'Booking is not cancelled.');
    }

    // Check if the logged-in user owns the booking
    if ($booking->passenger && $booking->passenger->user_id !== Auth::id()) {
        return redirect()->back()->with('error', 'You are not authorized to rebook this booking.');
    }
   
    return redirect()->route('bookings.selectSeats', [
        'pickup_location' => $booking->pickup_location,
        'destination' => $booking->destination,
        'scheduled_time' => $booking->scheduled_time,
    ])->with('success', 'You can now rebook your trip.');
}
}




       



