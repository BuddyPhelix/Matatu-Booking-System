@extends('layouts.admin')

@section('content')
    <h1>Create New Bus</h1>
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
    {{-- end error and success sessions --}}
    <div class="alert alert-info">
        <strong>Note:</strong> Please fill in all the required fields to create a new bus.
    </div>
    <form action="{{ route('bus.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="registration_number">Registration Number</label>
            <input type="text" name="registration_number" class="form-control">
        </div>
        <div class="form-group">
            <label for="bus_model">Bus Model</label>
            <input type="text" name="bus_model" class="form-control">
        </div>
        <div class="form-group">
            <label for="seating_capacity">Seating Capacity</label>
            <input type="number" name="seating_capacity" class="form-control">
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <input type="text" name="status" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
