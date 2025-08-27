<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookings;  
use App\Models\Passenger; 
use App\Models\Bus; 
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Route;
use Illuminate\Support\Facades\View;


class TicketController extends Controller
{
    public function download(Request $request,$booking_id)
    {
       
      
       try{
        $payment = Payment::where('booking_id', $booking_id)->firstOrFail();
       
        // Retrieve necessary data from the database
        $booking = Booking::findOrFail($booking_id);
        $seatNumber = $booking->seat_number;
        $passenger = Passenger::findOrFail($booking->passenger_id);
        $bus = Bus::findOrFail($booking->bus_id);
        $routes= Route::findOrFail($booking->route_id);
       
        // Retrieve fare based on your logic
        $fare = $payment->amount;

        $pdf = new Dompdf();
        // Generate PDF using the view file 'pdf.ticket
        $pdf->loadHtml(View::make('pdf.ticket', [
            'passenger' => $passenger->name,
            'bus' => $bus->registration_number,
            'scheduledTime' => $booking->scheduled_time,
            'seatNumber' => $seatNumber,
            'fare' => $fare,
            'paymentMethod' => 'M-Pesa',
            'paymentDate' => now(),
        ])->render());

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultFont', 'Arial');

        // Set the options
        $pdf->setOptions($options);

        // Render the PDF
        $pdf->render();

        // Return the PDF as a stream for download
        return $pdf->stream('ticket.pdf');
       
       }catch(\Exception $e){
        // Handle the exception
        return response()->json(['error' => 'An error occurred while generating the ticket: ' . $e->getMessage()], 500);
       } 
    }
   
}
