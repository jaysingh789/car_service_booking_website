@extends('layouts.app',['title' => 'Glemt adgangskode - Køb & Salg - Nyt & Brugt – Gratis privatannoncer & firmaprofiler - Find.dk Markedsplads | Find.dk','tag'=>'Køb, Salg, Nyt, Brugt, Køb og Salg, Nyt og Brugt, Firmaprofiler, Privatannoncer, Find.dk','description'=>'På Find.dk samler vi både privatannoncer og firmaprofiler, så det er nemt at navigere i kategorierne og finde netop det du søger efter. Vi har inddelt det i 6 annoncetyper; Sælges, Købes, Udlejes, Gives gratis væk, Serviceydelser, Firmaprofiler'])
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">
    <h2 class="md:text-3xl text-2xl p-2 text-center font-bold heading text-logo-logo-color-primary">{{__('forgot password for')}} <span class="text-logo-color-secondary">{{strtolower((__('your profile')))}}</span>
    </h2>
    <p class="text-color-third text-md font-thin text-center ">
       {{__('enter your email to receive a link to reset your password.')}}
    </p>
     <div class="flex justify-center mt-5">
            <div class="w-full max-w-[500px] py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">
   
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
        <form method="POST" action="{{ route('password.email') }}" class="w-full mx-auto relative">
        <!-- <div class="ellipse-yellow top-[100px] left-[100px]"></div>
            <div class="ellipse-blue bottom-[50px] top-auto left-auto right-[50px]"></div> -->
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <div class="flex flex-col">
                    <label class="text-color-primary font-semibold text-md my-1" for="email">{{__('email')}} <sup class="text-red-500">*</sup> </label>
                    <input id="email" value="{{old('email')}}" type="email" oninvalid="this.setCustomValidity('{{__('this field is required')}}')" name="email" required class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                    @error('email')
                    <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-center mt-4">
            <button type="submit" class="ms-3 rounded-md  action-button w-fit font-medium text-lg my-8 p-2 px-5">Send</button>
            </div>
        </form>
            </div>
    </div>
</div>



@endsection

