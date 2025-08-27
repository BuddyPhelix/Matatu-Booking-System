@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Discounts</h1>
    <p>Manage your bus Discount here.</p>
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
    <p>Here you can view, edit, and delete bus Discounts.</p>
    <a href="{{ route('discounts.create') }}" class="btn btn-primary">Create Discount</a>

   {{-- table of discounts --}}
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Discount Name</th>
                <th>Discount Percentage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($discounts as $discount)
                <tr>
                    <td>{{ $discount->id }}</td>
                    <td>{{ $discount->name }}</td>
                    <td>{{ $discount->percentage }}%</td>
                    <td>
                        <a href="{{ route('discounts.edit', $discount->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('discounts.destroy', $discount->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{-- Pagination links --}}      
</div>
@endsection
