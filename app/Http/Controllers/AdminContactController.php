<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {
       try {
            $contacts = Contact::all();
            return view('admin.contact.index', compact('contacts'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to fetch contacts: ' . $e->getMessage());
        }   
    }

   
    public function search(Request $request)
    {

        try {
            $searchTerm = $request->input('search');
            $contacts = Contact::where('name', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('email', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('message', 'LIKE', '%' . $searchTerm . '%')
                ->get();
                // success session
            if ($contacts->isEmpty()) {
                return redirect()->back()->with('error', 'No contacts found.');
            }
          
            return view('admin.contact.index', compact('contacts'))->with('success', 'Contacts found successfully.');   
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to search contacts: ' . $e->getMessage());
        }   
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     //
    // }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    // public function show(Contact $contact)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Contact  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contact $contact)
    {
        try{
            $contact->delete();
            return redirect()->back()->with('success', 'Contact deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete contact: ' . $e->getMessage());
        }
    }
}
