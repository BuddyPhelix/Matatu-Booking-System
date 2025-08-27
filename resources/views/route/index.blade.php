@extends('layouts.admin')

@section('content')
    <h1>Manage Routes</h1>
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
        <strong>Note:</strong> You can manage routes here. Click on "Add New Route" to create a new route.
    </div>
    <div class="alert alert-warning">
        <strong>Warning:</strong> Make sure to double-check the route details before saving.
    </div>
    <a href="{{ route('route.create') }}" class="btn btn-primary">Add New Route</a>
    <table class="table">
        <thead>
            <tr>
                <th>Route ID</th>
                <th>Bus ID</th>
                <th>Start Location</th>
                <th>End Location</th>
                <th>Distance</th>
                <th>Duration</th>
                <th>Fare</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($routes as $route)
                <tr>
                    <td>{{ $route->id }}</td>
                    <td>{{ $route->bus_id }}</td>
                    <td>{{ $route->start_location }}</td>
                    <td>{{ $route->end_location }}</td>
                    <td>{{ $route->distance }}</td>
                    <td>{{ $route->duration }}</td>
                    <td>{{ $route->fare }}</td>
                    <td>
                        <a href="{{ route('route.edit', ['route' => $route->id]) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('route.destroy', ['route' => $route->id]) }}" method="POST" style="display: inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
