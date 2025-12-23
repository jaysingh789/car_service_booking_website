@extends('layouts.app', ['title' => 'Opret profil - Køb & Salg - Nyt & Brugt – Gratis privatannoncer & firmaprofiler - Find.dk Markedsplads | Find.dk', 'tag' => 'Køb, Salg, Nyt, Brugt, Køb og Salg, Nyt og Brugt, Firmaprofiler, Privatannoncer, Find.dk', 'description' => 'På Find.dk samler vi både privatannoncer og firmaprofiler, så det er nemt at navigere i kategorierne og finde netop det du søger efter. Vi har inddelt det i 6 annoncetyper; Sælges, Købes, Udlejes, Gives gratis væk, Serviceydelser, Firmaprofiler'])
@section('content')

    <h2 class="md:text-3xl text-2xl p-2 pt-8 text-center font-bold heading text-logo-color-primary">{{ __('Register on') }}
        <span class="text-logo-color-secondary">{{ strtolower(__('platform')) }}</span>
    </h2>



<div class="flex justify-center mt-6">
    <div class="inline-flex rounded-lg border border-gray-300 bg-gray-100">
        <!-- Parent Button -->
        <button id="btn-parent" data-tab="parent"
            class="tab-button px-6 py-2 text-sm font-medium rounded-l-lg border-r focus:outline-none focus:ring-2 focus:ring-blue-500
            {{ (old('type', request()->type) === 'parent' || old('type', request()->type) === null) ? 'active bg-[--third] text-white' : 'bg-gray-100 text-gray-500' }}">
            Parent
        </button>

        <!-- Tutor Button -->
        <button id="btn-tutor" data-tab="tutor"
            class="tab-button px-6 py-2 text-sm font-medium rounded-r-lg focus:outline-none focus:ring-2 focus:ring-blue-500
            {{ (old('type', request()->type) === 'tutor') ? 'active bg-[--third] text-white' : 'bg-gray-100 text-gray-500' }}">
            Tutor
        </button>
    </div>
</div>



    <div class="flex max-w-[1240px] mx-auto mt-[20px] mb-[30px] justify-center px-6">
        <!-- Slider Images -->
        <div class="w-full max-w-[740px]   py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">

            <x-auth-session-status class="mb-4" :status="session('status')" />
            <x-auth-session-status class="mb-4" :status="session('success')" />
            <x-auth-session-status class="mb-4 text-red-500" :status="session('error')" />

            <!-- Session Status -->
            <form method="POST" action="{{ route('register') }}" id="tutorForm"
                class=" w-full relative  mx-auto tab-content">
                @csrf
                  <input type="hidden" name="type" value="tutor">
                <div class="grid md:grid-cols-2 grid-cols-1 gap-4">
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="firstName">
                                {{ __('first name') }} <sup class="text-red-500">*</sup> </label>
                            <input id="firstName" autocomplete="off" required type="text" value="{{ old('firstName') }}"
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{ __('this field is required') }}')" name="firstName"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent  border p-2 rounded-md ">
                            @error('firstName')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1"
                                for="lastName">{{ __('last name') }} <sup class="text-red-500">*</sup> </label>
                            <input id="lastName" autocomplete="off" required type="text" value="{{ old('lastName') }}"
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{ __('this field is required') }}')" name="lastName"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md   ">
                            @error('lastName')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="email">{{ __('email') }}<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="email" autocomplete="off" value="{{ old('email') }}" type="email"
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{ __('this field is required') }}')" name="email"
                                required
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('email')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1"
                                for="password">{{ __('password') }}<sup class="text-red-500">*</sup> </label>
                            <input id="password" autocomplete="off" required type="password" value=""
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{ __('this field is required') }}')" name="password"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('password')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1"
                                for="password">{{ __('confirm password') }}<sup class="text-red-500">*</sup> </label>
                            <input id="password_confirmation" autocomplete="off" required type="password" value=""
                                oninput="this.setCustomValidity('')"
                                oninvalid="this.setCustomValidity('{{ __('this field is required') }}')"
                                name="password_confirmation"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('password_confirmation')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center  justify-start gap-2 mt-4">
                    <input type="checkbox" required name="privacy_and_terms" id="privacy_and_terms"
                        class="form-checkbox h-4 w-4 text-logo-color-secondary focus:ring-0">
                    <p class="text-color-third text-md font-thin text-center ">
                        {{ __('accept') }} <a href="javascript:void(0);" onclick="openPopup('privacy')"
                            class="text-logo-color-secondary font-normal"> {{ __('privacy policy') }} </a>
                        {{ __('and') }} <a href="javascript:void(0);" onclick="openPopup('term')"
                            class="font-normal text-logo-color-secondary">
                            {{ __('terms of use') }} </a>
                    </p>
                </div>

                <div class="flex items-center  justify-between mt-1">
                    <p class="text-color-third text-md font-thin text-center ">
                        {{ __('already have a profile?') }} <a href="{{ route('login') }}"
                            class="text-logo-color-secondary font-normal">{{ __('log in - click here') }}</a>
                    </p>
                    <button type="submit" class="ms-3 rounded-md action-button w-fit font-medium text-lg my-8 p-2 px-5">
                        {{ __('create') }}</button>
                </div>
            </form>


            <form method="POST" action="{{ route('register') }}" id="parentForm"
                class=" w-full relative  mx-auto tab-content">
                @csrf
                <input type="hidden" name="type" value="parent">
                <div class="grid md:grid-cols-2 grid-cols-1 gap-4">
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="name">
                                {{ __('Name') }} <sup class="text-red-500">*</sup> </label>
                            <input id="name" autocomplete="off" required type="text" value="{{ old('name') }}" name="name"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent  border p-2 rounded-md ">
                            @error('name')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="your_email">{{ __('email') }}<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="your_email" autocomplete="off" value="{{ old('email') }}" type="email" name="email"
                                required
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('email')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1"
                                for="your_password">{{ __('password') }}<sup class="text-red-500">*</sup> </label>
                            <input id="your_password" autocomplete="off" required type="password" value="" name="password"
                                class="form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md ">
                            @error('password')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="flex items-center  justify-start gap-2 mt-4">
                    <input type="checkbox" required name="privacy_and_terms" id="your_privacy_and_terms"
                        class="form-checkbox h-4 w-4 text-logo-color-secondary focus:ring-0">
                    <p class="text-color-third text-md font-thin text-center ">
                        {{ __('accept') }} <a href="javascript:void(0);" onclick="openPopup('privacy')"
                            class="text-logo-color-secondary font-normal"> {{ __('privacy policy') }} </a>
                        {{ __('and') }} <a href="javascript:void(0);" onclick="openPopup('term')"
                            class="font-normal text-logo-color-secondary">
                            {{ __('terms of use') }} </a>
                    </p>
                </div>

                <div class="flex items-center  justify-between mt-1">
                    <p class="text-color-third text-md font-thin text-center ">
                        {{ __('already have a profile?') }} <a href="{{ route('login') }}"
                            class="text-logo-color-secondary font-normal">{{ __('log in - click here') }}</a>
                    </p>
                    <button type="submit" class="ms-3 rounded-md action-button w-fit font-medium text-lg my-8 p-2 px-5">
                        {{ __('create') }}</button>
                </div>
            </form>


        </div>
    </div>

    
    <script>
        // convert into jquery

        $(document).ready(function () {
            const $btnParent = $('#btn-parent');
            const $btnTutor = $('#btn-tutor');

            function activate($btn, $otherBtn) {
                $btn.addClass("bg-[--third] text-white")
                    .removeClass("bg-gray-100 text-gray-500");

                $otherBtn.addClass("bg-gray-100 text-gray-500")
                    .removeClass("bg-[--third] text-white");
            }

            $btnParent.on("click", function () {
                activate($btnParent, $btnTutor);
            });

            $btnTutor.on("click", function () {
                activate($btnTutor, $btnParent);
            });


            var activeTab = $('.tab-button.active').data('tab');
            $('.tab-content').hide();
            $('#' + activeTab + 'Form').show();


            $('.tab-button').on('click', function () {
                var tab = $(this).data('tab');
                $('.tab-button').removeClass('active');
                $(this).addClass('active');
                $('.tab-content').hide();
                $('#' + tab + 'Form').show();
            });
        });

    </script>


    <script>
        function openPopup(page) {
            let url = '';
            if (page === 'term') {
                url = '{{ route('term') }}'; // Replace with the correct route for terms
            } else if (page === 'privacy') {
                url = '{{ route('privacy') }}'; // Replace with the correct route for privacy
            }
            window.open(url, 'popupWindow', 'width=800,height=600,scrollbars=yes,resizable=yes');
        }
    </script>

    <script>
        $(document).ready(function () {

            // Initialize validation
            $("#tutorForm").validate({
                errorClass: "text-red-500 text-sm", // Error message styling
                validClass: "border-gray-400",
                onkeyup: function (element) {
                    $(element).valid(); // Validate on keyup (typing)
                },
                onfocusout: function (element) {
                    $(element).valid(); // Validate on blur (focus out)
                },
                errorPlacement: function (error, element) {
                    error.insertAfter(element); // Error message placement
                },
                highlight: function (element) {
                    $(element).addClass("border-red-500").removeClass(
                        "border-gray-400"); // Field styling on error
                },
                unhighlight: function (element) {
                    $(element).removeClass("border-red-500").addClass(
                        "border-gray-400"); // Field styling on valid
                },
                rules: {
                    firstName: {
                        required: true,
                        minlength: 2,
                        maxlength: 50
                    },
                    lastName: {
                        minlength: 2,
                        maxlength: 50
                    },
                    userName: {
                        required: false,
                        minlength: 6,
                        maxlength: 20,
                        noSpaces: true,
                    },
                    email: {
                        required: true,
                        email: true // Ensures the email is in the correct format
                    },
                    privacy_and_terms: {
                        required: true,
                    },
                    password: {
                        required: true,
                        minlength: 8, // Minimum length of 8 characters
                        // letters: true,
                        // mixedCase: true,
                        // numbers: true,
                        // symbols: true
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: "#password" // Ensure it matches the password field
                    }
                },

            });
        });
    </script>




    <script>
        $(document).ready(function () {

            // Initialize validation
            $("#parentForm").validate({
                errorClass: "text-red-500 text-sm", // Error message styling
                validClass: "border-gray-400",
                onkeyup: function (element) {
                    $(element).valid(); // Validate on keyup (typing)
                },
                onfocusout: function (element) {
                    $(element).valid(); // Validate on blur (focus out)
                },
                errorPlacement: function (error, element) {
                    error.insertAfter(element); // Error message placement
                },
                highlight: function (element) {
                    $(element).addClass("border-red-500").removeClass(
                        "border-gray-400"); // Field styling on error
                },
                unhighlight: function (element) {
                    $(element).removeClass("border-red-500").addClass(
                        "border-gray-400"); // Field styling on valid
                },
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 50
                    },

                    email: {
                        required: true,
                        email: true // Ensures the email is in the correct format
                    },
                    privacy_and_terms: {
                        required: true,
                    },
                    password: {
                        required: true,
                        minlength: 3, // Minimum length of 8 characters
                        // letters: true,
                        // mixedCase: true,
                        // numbers: true,
                        // symbols: true
                    }
                },

            });
        });
    </script>

@endsection