<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentMethod;


class PaymentMethodController extends Controller
{
    public function create()
    {
    try{
        $user = Auth::user();
        $userPaymentMethods = $user->paymentMethods; // Adjusted variable name
        $discounts=Discount::all();

        return view('create', compact('userPaymentMethods','discounts')); // Adjusted variable name
    }catch(\Exception $e){
        return redirect()->back()->with('error', 'An error occurred while fetching payment methods.');

    }
    }

    public function store(Request $request)
    {
        try{
            // Validation
        $validatedData = $request->validate([
            'payment_method' => 'required',
            // Add more validation rules as needed
        ]);

        // Logic to store the payment method
        $user = Auth::user();
        $paymentMethod = new PaymentMethod();
        $paymentMethod->user_id = $user->id;
        $request['payment_methodinfo'] = '254'.substr($request->payment_methodinfo,1);
        $paymentMethod->payment_method = $request->payment_method;
        $paymentMethod->payment_methodinfo = $request->payment_methodinfo; // Assign the correct value

        $paymentMethod->save();

        return redirect()->route('payment-methods.create')->with('success', 'Payment method added successfully.');
        }catch(\Exception $e){
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    }

    public function edit($id){
        try{
            $user = Auth::user();
            $paymentMethod = PaymentMethod::findOrFail($id);
            return view('payment.edit', compact('paymentMethod'));
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'An error occurred while fetching payment method details.');
        }

    }
    // update
    public function update(Request $request, $id)
    {
        try{
            // Validation
            $validatedData = $request->validate([
                'payment_method' => 'required',
                // Add more validation rules as needed
            ]);

          
            // Logic to update the payment method
            $paymentMethod = PaymentMethod::findOrFail($id);
            $paymentMethod->payment_method = $request->payment_method;
            $paymentMethod->payment_methodinfo = '254'.substr($request->mpesa_phone,1);
            $paymentMethod->save();
            // success session
            session()->flash('success', 'Payment method updated successfully.');

            return redirect()->route('payment-methods.create')->with('success', 'Payment method updated successfully.');
        }catch(\Exception $e){
            // error session
            session()->flash('error', 'An error occurred while updating the payment method.');
            return redirect()->back()->withErrors($e->getMessage())->withInput();
        }
    } 
    public function destroy($id)
    {
        try{
            $paymentMethod = PaymentMethod::findOrFail($id);
            $paymentMethod->delete();
            return redirect()->route('payment-methods.create')->with('success', 'Payment method deleted successfully.');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'An error occurred while deleting the payment method.');
        }
    }     
}
