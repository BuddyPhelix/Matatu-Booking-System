@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Edit Schedule</h1>
    {{-- error and success messages here  --}}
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
    <p>Update the details below to edit the bus schedule.</p>
    <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Back to Schedules</a>

    {{-- Form to edit the schedule --}}
    <form action="{{ route('schedules.update', ['schedule' => $schedule->id]) }}" method="post">

        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="route_id">Route</label>
            <select name="route_id" id="route_id" class="form-control">
                @foreach ($routes as $route)
            
                <option value="{{ $route->id }}" @if ($schedule->route_id === $route->id) selected @endif>
                    {{ $route->start_location }} to {{ $route->end_location }}
                </option>
                @endforeach
            </select>
    
        </div>

        <div class="form-group">
            <label for="bus_id">Bus</label>
            <select name="bus_id" id="bus_id" class="form-control">
                 @foreach ($buses as $bus)
                 <option value="{{ $bus->id }}" @if ($schedule->bus_id === $bus->id) selected @endif>
                    {{ $bus->registration_number }} - {{ $bus->bus_model }}
                 </option>
                 @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="departure_time">Departure Time</label>
            <input type="time" name="departure_time" id="departure_time" class="form-control" value="{{ $schedule->departure_time }}">
        </div>
        <div class="form-group">
            <label for="arrival_time">Arrival Time</label>
            <input type="time" name="arrival_time" id="arrival_time" class="form-control" value="{{ $schedule->arrival_time }}">
        </div>
        <div class="form-group">
            <label for="schedule_date">Schedule Date</label>
            <input type="date" name="schedule_date" id="schedule_date" class="form-control" value="{{ $schedule->schedule_date }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
