@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Create New Discount</h1>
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
 {{-- Back to discounts  link--}}
    <a href="{{ route('discounts.index') }}" class="btn btn-secondary mb-4">Back to Discounts</a>

    {{-- Create Discount Form --}}
 {{-- Create Discount Form --}}
 <form action="{{ route('discounts.update', $discount->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Discount Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $discount->name) }}" required
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <div class="mb-4">
        <label for="percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
        <input type="number" name="percentage" id="percentage" min="1" max="100"
               value="{{ old('percentage', $discount->percentage) }}" required
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
    </div>

    <button type="submit"
            class="btn btn-primary px-4 py-2 rounded hover:bg-blue-700 transition">
        Update Discount
    </button>
</form>

        


     
</div>
@endsection
