@extends('layouts.admin')

@section('content')
    <h1>Edit Bus</h1>
    {{-- error and success sessions --}}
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
    {{-- input errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- end input errors --}}
    {{-- end error and success sessions --}}
    <div class="alert alert-info">
        <strong>Note:</strong> You can edit bus details here. Make sure to double-check the information before saving.
    </div>
    <div class="alert alert-warning">
        <strong>Warning:</strong> Ensure that the bus details are accurate to avoid any issues with bookings.
    </div>
    <form action="{{ route('bus.update', ['bu' => $bus->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="registration_number">Registration Number</label>
            <input type="text" name="registration_number" class="form-control" value="{{ $bus->registration_number }}">
        </div>
        <div class="form-group">
            <label for="bus_model">Bus Model</label>
            <input type="text" name="bus_model" class="form-control" value="{{ $bus->bus_model }}">
        </div>
        <div class="form-group">
            <label for="seating_capacity">Seating Capacity</label>
            <input type="number" name="seating_capacity" class="form-control" value="{{ $bus->seating_capacity }}">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <input type="text" name="status" class="form-control" value="{{ $bus->status }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
