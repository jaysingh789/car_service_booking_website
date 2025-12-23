@extends('layouts.app',['title' => 'Gratis privatannoncer og virksomhedsprofiler - Køb og Salg, Nyt og Brugt - Vi er til for dig | Find.dk','tag'=>'Køb, Salg, Nyt, Brugt, Køb og Salg, Nyt og Brugt, virksomhedsprofiler, Privatannoncer, Find.dk','description'=>'På Find.dk samler vi både privatannoncer og virksomhedsprofiler, så det er nemt at navigere i kategorierne og finde netop det du søger efter. Vi har inddelt det i 6 annoncetyper; Sælges, Købes, Udlejes, Gives gratis væk, Serviceydelser, virksomhedsprofiler'])
@section('content')
<div class="main mx-auto w-full max-w-screen-xl p-4 ">
    <!-- main banner  -->
    <div class="hero mx-auto w-full max-w-screen-xl  mt-14 py-6 lg:py-8">
        <div class="grid grid-cols-1 gap-x-20 gap-y-8 md:grid-cols-2">
            <div class="flex flex-col relative">
                <div class="ellipse-blue">
                </div>
                <span class="md:text-8xl text-6xl font-bold heading text-logo-color-primary">-50<span class="text-logo-color-secondary">3-</span> </span>
                <span class="heading uppercase text-logo-color-primary font-bold md:text-3xl text-2xl my-8">OOPS! - Service Unavailable!</span>
                <p class="text-color-third text-md font-light">{{__("Champtutors is your ultimate destination for achieving academic greatness. We are a premier tutoring service dedicated to transforming students into champions of their own learning. Our platform connects you with expert tutors who provide personalized, one-on-one sessions tailored to your unique needs. Whether you're aiming to conquer challenging subjects, improve your grades, or prepare for competitive exams, our dedicated instructors are here to guide you.")}}</p>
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