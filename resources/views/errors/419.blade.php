@extends('layouts.app',['title' => '419'])
@section('content')
<div class="main mx-auto w-full max-w-screen-xl p-4 ">
    <!-- main banner  -->
    <div class="hero mx-auto w-full max-w-screen-xl  mt-14 py-6 lg:py-8">
        <div class="grid grid-cols-1 gap-x-20 gap-y-8 md:grid-cols-2">
            <div class="flex flex-col relative">
                <div class="ellipse-blue">
                </div>
                <span class="md:text-8xl text-6xl font-bold heading text-logo-color-primary">-41<span class="text-logo-color-secondary">9-</span> </span>
                <span class="heading uppercase text-logo-color-primary font-bold md:text-3xl text-2xl my-8">Sorry, your session has expired. Please refresh and try again!</span>
                <p class="text-color-third text-md font-light">{{__("If you continue to have issues, please contact us at")}}</p>
                <a href="{{url('/')}}" class="action-button w-fit font-medium text-lg my-8 p-2 px-5 whitespace-nowrap rounded-lg">Back to home</a>                
                <br />          
            </div>
            <div class="w-full flex justify-center relative">
                <div class="ellipse-yellow">
                </div>
                <img class="w-full" src="{{asset('images/hero3.png')}}" style="border-radius: 25px;" alt="">
            </div>
        </div>
    </div>
</div>


@endsection