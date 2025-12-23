@extends('layouts.app', ['title' => 'Login til Find.dk - Køb & Salg - Nyt & Brugt – Gratis privatannoncer & firmaprofiler - Find.dk Markedsplads | Find.dk', 'tag' => 'Køb, Salg, Nyt, Brugt, Køb og Salg, Nyt og Brugt, Firmaprofiler, Privatannoncer, Find.dk', 'description' => 'På Find.dk samler vi både privatannoncer og firmaprofiler, så det er nemt at navigere i kategorierne og finde netop det du søger efter. Vi har inddelt det i 6 annoncetyper; Sælges, Købes, Udlejes, Gives gratis væk, Serviceydelser, Firmaprofiler'])
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">
        <!-- Session Status -->
        <h2 class="md:text-3xl text-2xl p-2 text-center font-bold heading text-logo-color-primary">{{__('log in to')}} <span
                class="text-logo-color-secondary"> {{strtolower(__('your profile'))}}</span>
        </h2>
        <p class="text-color-third text-md font-thin text-center">
            {{__('enter your email and password to log in to your profile')}}
        </p>

        <div class="flex justify-center mt-5">
            <div class="w-full max-w-[500px] py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">

                <form method="POST" action="{{ route('login') }}" class=" w-full relative   mx-auto">
                    <!-- <div class="ellipse-yellow top-[100px] left-[100px]"></div>
                <div class="ellipse-blue bottom-[50px] top-auto left-auto right-[50px]"></div> -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    @isset($message)
                       <p class="alert text-green-500 text-center"> {{ $message }} </p>
                    @endisset
                    @csrf
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="email">{{__('email')}} <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="email" autocomplete="off" value="{{ old('email') }}" type="email"
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{__('this field is required')}}')" name="email" required
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('email')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="password">{{__('password')}}
                                <sup class="text-red-500">*</sup> </label>
                            <input id="password" oninput="this.setCustomValidity('')" required type="password" value=""
                                oninvalid="this.setCustomValidity('{{__('this field is required')}}')" name="password"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('password')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <!-- Remember Me -->
                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember" type="checkbox"
                                class="form-checkbox h-4 w-4 text-logo-color-secondary focus:ring-0" name="remember"
                                value="1">
                            <span class="ms-2 text-sm text-color-third">{{ __('stay logged in')}}</span>
                        </label>
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-color-third  rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                href="{{ route('password.request') }}">
                                {{ __('forgot password?') }}
                            </a>
                        @endif
                        <button type="submit"
                            class="ms-3 rounded-md action-button w-fit font-medium text-lg my-8 p-2 px-5">{{ __('Login') }}</button>
                    </div>
                    <p class="text-color-third text-md font-thin text-center ">
                        {{__('don\'t have a profile?')}} <a href="{{ route('register') }}"
                            class="text-logo-color-secondary">{{__('create profile here!')}}</a>
                    </p>
                </form>
            </div>
        </div>
    </div>


    

@endsection