@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-semibold mb-4">Contact Details</h2>
        {{-- success and error --}}
        @if (session('success'))
            <div class="bg-green-500 text-green-500 p-4 rounded mb-4">
                {{ session('success') }}
            </div>  
        @endif
        @if (session('error'))
            <div class="bg-red-500 text-black p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
       
{{-- search contact --}}
        <form action="{{ route('admincontact.search') }}" method="GET" class="mb-4">
            @csrf
            @method('GET')
            <input type="text" name="search" placeholder="Search by name or email" class="border rounded px-4 py-2">
            <button type="submit" class="bg-blue-500  px-4 py-2 rounded">Search</button>
        </form>

      
        <div class="mt-8">
            <!-- Display lost item report details -->
            <h3 class=" font-semibold mb-3 text-5xl">User Contacts</h3>
            @foreach($contacts as $contact)
        
                <p>Name: {{ $contact->name }}</p>
                <p>Email: {{ $contact->email }}</p>
                <p>Message: {{ $contact->messsage }}</p>
                <hr class="my-4">
                {{-- destroy --}}
                <form action="{{ route('admincontact.destroy', $contact->id) }}" method="POST" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-700  px-4 py-2 rounded">Delete</button>
                </form>
            @endforeach
        </div>
    </div>
@endsection
