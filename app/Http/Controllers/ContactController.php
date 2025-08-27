<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class ContactController extends Controller{
    public function index()
    {
        return view('contact.contact');
    }

    public function send(Request $request)
    {
      
       try{
         // Validate the form data
         $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);
  $user=User::findOrFail($request->user()->id);
  $user->contact()->create($request->all());
  // success session
    session()->flash('success', 'Your message has been sent successfully!');
       
    return redirect()->route('contact.index')->with('success', 'Your message has been sent successfully!');
       }catch(\Exception $e){
      // error session
      session()->flash('error', 'An error occurred while sending your message. Please try again later.');
        return redirect()->route('contact')->withErrors($e->getMessage())->withInput();

       }
}


}

