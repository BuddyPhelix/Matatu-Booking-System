<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\MpesaService;
use Illuminate\Support\Facades\Http;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\Passenger;


class MpesaPaymentController extends Controller
{
    protected $consumerKey;
    protected $consumerSecret;
    protected $baseUrl;
    protected $shortcode;
    protected $passkey;
    protected $callbackUrl;

    public function __construct()
    {
        $this->consumerKey = config('services.mpesa.mpesa_consumer_key');
        $this->consumerSecret = config('services.mpesa.mpesa_consumer_secret');
        $this->baseUrl = "https://sandbox.safaricom.co.ke";
       
        $this->shortcode =(int) config('services.mpesa.mpesa_shortcode');
        $this->passkey = config('services.mpesa.mpesa_passkey');
        $this->callbackUrl = config('services.mpesa.mpesa_callback_url');
    }

     // Generate STK Push Password
     private function generatePassword()
     {
     
         $timestamp = now()->format('YmdHis');
         return base64_encode($this->shortcode . $this->passkey . $timestamp);
     }
        // Generate Access Token
        public function getAccessToken()
        {
            $response = Http::withBasicAuth( $this->consumerKey , $this->consumerSecret)    ->withoutVerifying()->get("https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
    
            if ($response->successful()) {
                return $response->json()['access_token'];
            }
    
            return null;
        }

         // Simulate M-Pesa Express (STK Push)
     public function stkPushSimulate($amount, $phone, $accountReference,$transactionDesc)
     {
         $accessToken = $this->getAccessToken();
         if (!$accessToken) {
             session()->flash('error', 'Failed to obtain access token');
             return redirect()->back();
         }
 
         $payload = [
             'BusinessShortCode' => $this->shortcode,
             'Password' => $this->generatePassword(),
             'Timestamp' => now()->format('YmdHis'),
             'TransactionType' => 'CustomerPayBillOnline',
             'Amount' => $amount,
             'PartyA' => 254708374149,
             'PartyB' => $this->shortcode,
             'PhoneNumber' => $phone,
             'CallBackURL' => $this->callbackUrl,
             'AccountReference' => $accountReference,
             'TransactionDesc' => $transactionDesc,
         ];
 
         $response = Http::withToken($accessToken)->withoutVerifying()
             ->post("https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest", $payload);
 
         return $response->json();
     }


    public function initiatePayment(Request $request)
{
 
 
   
    try{

        $fare= $request->input('fare');
        $discount= $request->input('discount');
        $fare=(int)$fare;
      $discount=(int)$discount;
     $discount=($discount/100)*$fare;
     $totalFare=(int)round($fare-$discount);


        // $totalFare=(int)round( (int)$fare - ($discount/100 * (int)$fare));
    
    // Perform the STK Push
        $response = $this->stkPushSimulate($totalFare, $request->input('payment_method'), "Online Booking Super Metro", "Payment for booking id" .$request->input('booking_id') );
// if(isset($response['errorCode'])){
//     session()->flash('error', 'Payment failed please try again : ' . $response['errorCode']);
//     return redirect()->back(); 
// }
        // if ($response['ResponseCode'] != '0') {
        //     session()->flash('error', 'Payment failed please try again : ' . $response['ResponseDescription']);
        //     return redirect()->back();
        // }
        $booking = Booking::find($request->input('booking_id'));
        if (!$booking) {
            session()->flash('error', 'Booking not found');
            return redirect()->back();
        }
      
     
        $booking->payments()->create([
            'booking_id' => $request->input('booking_id'),
            'passenger_id' => $booking->passenger_id,
            'amount' => $totalFare,
            'payment_method' => 'mpesa',
            'status' => 'pending',
            'payment_date' => now(),
        ]);
    
        $passenger=Passenger::findOrFail($booking->passenger_id);
        $bus=Bus::findOrFail($booking->bus_id);
     
        
        session()->flash('success', 'Payment initiated successfully. Please complete the payment on your M-Pesa by entering a valid pin.');
      
        return redirect()->route('bookings.confirmation', [
            'booking_id' => $booking->id,
            'passenger' => $passenger,
            'bus' => $bus,
            'scheduledTime' => $booking->scheduled_time,
            'selectedSeatNumber' => $booking->seat_number,
            'fare' => (string)$totalFare,
            'discount' => $discount,
            'paymentMethod' => 'Mpesa', // You can modify this based on your logic
            'paymentDate' => now(), // You can modify this based on your logic
        ]);

    }catch(\Exception $e){
       
              
        session()->flash('error', 'An error occurred while processing your payment: ' . $e->getMessage());
        return redirect()->back()->withErrors($e->getMessage())->withInput();
    }

}
public function handleCallback(Request $request)
{
    // Log the incoming request data for debugging
    Log::info('M-Pesa Callback Received:', $request->all());

    // Extract relevant data from the callback
    $resultCode = $request->input('Body.stkCallback.ResultCode');
    $resultDesc = $request->input('Body.stkCallback.ResultDesc');
    $merchantRequestID = $request->input('Body.stkCallback.MerchantRequestID');
    $checkoutRequestID = $request->input('Body.stkCallback.CheckoutRequestID');
    $amount = $request->input('Body.stkCallback.CallbackMetadata.Item.Amount.0.value');

    // Handle the M-Pesa callback logic here
    // You can update the transaction status in your database, send notifications, etc.

    // Return a response to M-Pesa
    return response()->json(['message' => 'Callback received'], 200);
}

}
