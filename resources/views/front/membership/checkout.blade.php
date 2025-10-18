@php
    // Redirect back if data is not available
    if (!isset($data) || $data === null) {
        abort(404, 'Membership plan not found');
    }
@endphp

@extends('layouts.app')

@section('content')
    <!-- Uni Banner Area Start -->
    <div class="uni-banner">
        <div class="container">
            <div class="uni-banner-text">
                <h1>Membership Checkout</h1>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Membership Checkout</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Uni Banner Area End -->

    <!-- Check Out Area Start -->
    <div class="checkout-area pt-100 pb-70">
        <div class="container">
            <form action="{{ route('user.subscription.store') }}" method="post">
                @csrf
                <div class="checkout-user">
                    <h4>Membership Information</h4>
                    <h6>{{ $data->description ?? 'N/A' }}</h6>
                    <input type="hidden" name="plan_id" value="{{ $data->id ?? '' }}">
                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                    <p>The price for membership is INR {{ $data->price ?? '0' }} now.</p>
                    <button style="display:none" type="submit" id="place_order_button">Submit</button>
                    <button class="default-button" type="button" id="place_order" onclick="handlePayment()">Pay Now</button>
                    {{-- <i class="fas fa-sign-out-alt"></i> --}}
                    {{-- <span>Already have an account? <a href="{{ route('user.login') }}">Click here to Log In</a></span> --}}
                </div>
            </form>
        </div>
    </div>
    <!-- Check Out Area End -->

    @push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function handlePayment() {
            @if($data && $data->id)
            // Your Razorpay payment logic here
            var options = {
                "key": "{{ config('services.razorpay.key') }}",
                "amount": "{{ ($data->price ?? 0) * 100 }}", // Amount in paise
                "currency": "INR",
                "name": "Membership Plan",
                "description": "{{ $data->description ?? 'N/A' }}",
                "handler": function (response) {
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id || '';
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id || '';
                    document.getElementById('razorpay_signature').value = response.razorpay_signature || '';
                    document.getElementById('place_order_button').click();
                },
                "prefill": {
                    "name": "{{ auth()->user()->name ?? '' }}",
                    "email": "{{ auth()->user()->email ?? '' }}",
                    "contact": "{{ auth()->user()->phone ?? '' }}"
                },
                "theme": {
                    "color": "#F37254"
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
            @else
            alert('Invalid membership plan data');
            @endif
        }
    </script>
    @endpush
@endsection
