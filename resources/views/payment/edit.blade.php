@extends('layouts.user')

@section('content')
<div class="container">
    <!-- Add Payment Method Card -->
    <div class="card">
        <div class="card-header">
            <h2>Add Payment Method</h2>
            {{-- error and success sessions here --}}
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
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>  
            @endif
        </div>
        <div class="card-body">
            <!-- Add payment method form -->
            <form method="POST" action="{{ route('payment-methods.update',$paymentMethod->id) }}" id="paymentMethodForm">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="payment_method">Select Payment Method:</label>
                    <select name="payment_method" id="payment_method" class="form-control" value="{{ $paymentMethod->payment_method }}" required>
                        <option value="card" disabled>Credit/Debit Card</option>
                        <option value="mpesa" >M-Pesa</option>
                        <option value="sasapay" disabled>SasaPay</option>
                        <!-- Add more payment methods -->
                    </select>
                </div>

              

                <div id="mpesa_fields">
                    <!-- M-Pesa details fields -->
                    <label for="mpesa_phone">M-Pesa Phone Number:</label>
                    <input type="text" name="mpesa_phone" id="mpesa_phone" class="form-control" value="{{ '0' . substr($paymentMethod->payment_methodinfo, 3) }}" placeholder="M-Pesa Phone Number" maxlength="10" required>
                    <!-- Add more M-Pesa details fields as needed -->
                </div>

                <button type="submit" class="btn btn-primary">Add Payment Method</button>
            </form>

        </div>
    </div>
  

 
    @endsection



