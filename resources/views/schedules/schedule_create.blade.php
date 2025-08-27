@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Create Schedule</h1>
    {{-- error and success --}}
    {{-- messages here  --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <p>Fill in the details below to create a new bus schedule.</p>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Back to Schedules</a>

    {{-- Form to create a new schedule --}}
    <form action="{{ route('schedules.store') }}" method="post">
        @csrf
        <div class="form-group">
            <label for="route_id">Route</label>
            <select name="route_id" id="route_id" class="form-control">
                @foreach ($routes as $route)
                    <option value="{{ $route->id }}">{{ $route->start_location }} to {{ $route->end_location }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="bus_id">Bus</label>
            <select name="bus_id" id="bus_id" class="form-control">
                @foreach ($buses as $bus)
                    <option value="{{ $bus->id }}">{{ $bus->registration_number }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="departure_time">Departure Time</label>
            <input type="time" name="departure_time" id="departure_time" class="form-control">
        </div>
        <div class="form-group">
            <label for="arrival_time">Arrival Time</label>
            <input type="time" name="arrival_time" id="arrival_time" class="form-control">
        </div>
        <div class="form-group">
            <label for="schedule_date">Schedule Date</label>
            <input type="date" name="schedule_date" id="schedule_date" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
