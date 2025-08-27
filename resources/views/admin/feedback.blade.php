@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-semibold mb-4">Feedback Details</h2>
        
        <div>
            <!-- Display feedback details -->
            <h3 class=" font-semibold mb-3 text-5xl">Feedback</h3>
            @foreach($feedbacks as $feedback)
                <p>{{ $feedback->feedback }}</p>
                {{-- delete feedback --}}
                <form action="{{ route('admin.feedback.delete', $feedback->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                </form>
                <hr class="my-4">
            @endforeach
        </div>

      
        <div class="mt-8">
            <!-- Display lost item report details -->
            <h3 class=" font-semibold mb-3 text-5xl">Lost Item Reports</h3>
            @foreach($lostItemReports as $report)
        
                <p>Bus Registration: {{ $report->bus_registration }}</p>
                <p>Travel Date: {{ $report->travel_date }}</p>
                <p>Luggage Description: {{ $report->luggage_description }}</p>
                {{-- delete lostItemReports --}}
                <form action="{{ route('admin.lostItemReports.delete', $report->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                </form>
                <hr class="my-4">
            @endforeach
        </div>
    </div>
@endsection
