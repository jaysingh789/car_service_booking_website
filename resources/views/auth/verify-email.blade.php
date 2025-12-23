
@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">
         <div class="flex justify-center mt-5">
            <div class="w-full max-w-[500px] py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">
            <!-- <div class="ellipse-yellow top-[100px] left-[100px]"></div>
            <div class="ellipse-blue bottom-[50px] top-auto left-auto right-[50px]"></div> -->

            <div class="mb-4 text-sm text-color-third">
               
                {{ __('thank you for signing up! please check your email and click the link to confirm your registration.')}}
            </div>
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ __('a new confirmation link has been sent to the email address you provided during registration.')}}
                </div>
            @endif
            <div class="mt-4 flex items-center justify-center md:flex-row flex-col">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <div>
                        <button type="submit" class="action-button inline-flex  mt-4 items-center px-4 py-2  border border-transparent rounded-md font-semibold text-xs  uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                           {{__('resend email')}}
                        </button>
                    </div>
                </form>
                {{-- <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Log ud') }}
                    </button>
                </form> --}}
            </div>
        </div>
   </div>
    </div>
@endsection

