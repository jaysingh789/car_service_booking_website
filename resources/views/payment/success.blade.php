


@extends('layouts.app')
@section('content')

<div class="main mx-auto w-full max-w-screen-xl p-4 ">
    <div class="section md:mt-16 pt-5 mt-5 relative overflow-y-visible ">
        <div class="bg-white shadow-lg rounded-2xl p-10 text-center max-w-md m-auto">
    <div class="flex justify-center mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
      </svg>
    </div>
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful</h1>
    <p class="text-gray-600 mb-6">Thank you for your payment! Your transaction has been completed successfully.</p>

    @if(isset($order_id))
      <p class="text-gray-500 mb-2">Order ID:</p>
      <p class="font-semibold text-gray-800 text-lg mb-6">{{ $order_id }}</p>
    @endif

    <a href="{{ url('/') }}" 
       class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition">
      Back to Home
    </a>
  </div>
    </div>
</div>


@endsection
