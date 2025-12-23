@extends('layouts.app')
@section('content')

    <div class="main mx-auto w-full max-w-screen-xl p-4 ">
        <div class="section md:mt-16 pt-5 mt-5 relative overflow-y-visible ">
            <div class="bg-white shadow-lg rounded-2xl p-10 text-center max-w-md m-auto">
                <div class="flex justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Cancelled</h1>
                <p class="text-gray-600 mb-6">Your payment was cancelled or could not be completed. No charges were made.
                </p>

                <a href="{{ url('/paynow') }}"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition">
                    Try Again
                </a>
            </div>
        </div>
    </div>

    
@endsection