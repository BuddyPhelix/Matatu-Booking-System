@extends('layouts.homepage')

@section('content')
<div class="container mx-auto w-full px-4">

    <div class="flex flex-col md:flex-row justify-center items-center min-h-screen space-y-6 md:space-y-0 md:space-x-8">
        {{-- error and success --}}
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}    
        </div>
        @endif
        {{-- end error and success --}}

        <!-- Route Details Card -->
        <div class="w-full md:w-1/2">
            <div class="bg-black bg-opacity-75 border border-white border-opacity-30 rounded-xl p-6 hover:bg-opacity-90 transition">
                <h5 class="text-2xl font-semibold text-white mb-4">Select Seat</h5>
                <p class="text-white"><strong>Selected Route Details:</strong></p>
                
                <p class="text-white"><strong>Pickup Location:</strong> {{ $pickupLocation }}</p>
                <p class="text-white"><strong>Destination:</strong> {{ $destination }}</p>
                <p class="text-white"><strong>Scheduled Time:</strong> {{ $scheduledTime }}</p>
            </div>
        </div>

        <!-- Buses Grid -->
        <div class="w-full md:w-1/2">
            <div class="bg-black bg-opacity-75 border border-white border-opacity-30 rounded-xl p-6">
                <h3 class="text-2xl font-semibold text-white mb-4">Available Buses:</h3>
                <div class="bg-black bg-opacity-90 border border-white border-opacity-30 rounded-xl p-4 space-y-2 hover:bg-opacity-95 transition">
                    <h5 class="text-xl font-semibold text-white">Bus: {{ $availableBus->registration_number }}</h5>
                    <p class="text-white">Model: {{ $availableBus->bus_model }}</p>
                    <p class="text-white">Capacity: {{ $availableBus->seating_capacity }}</p>
                    <p class="text-white">Bus ID: {{ $availableBus->id }}</p>
                
                    @if ($route)
                        <p class="text-white">Price: Ksh{{ $route->fare }}</p>
                        <form action="{{ route('bookings.seatSelection', [
                            'busId' => $availableBus->id,
                            'scheduledTime' => $scheduledTime,
                            'pickupLocation' => $pickupLocation,
                            'destination' => $destination
                        ]) }}" method="GET">
    @csrf
    @method('GET')
    <button type="submit" class="inline-block bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg text-sm">
        Select Seat
    </button>
</form>

                    @else
                        <p class="text-white">Price: Not available</p>
                        <p class="text-white">Select Seat: N/A</p>
                    @endif
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection
