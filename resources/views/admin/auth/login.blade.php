@extends('layouts.app', ['title' => 'Champtutors - Login', 'tag' => 'listing website, Champtutors', 'description' => 'Champtutors'])
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">
        <!-- Session Status -->
       <h2 class="md:text-3xl text-2xl p-2 text-center font-bold heading text-logo-color-primary">
    Log in to <span class="text-logo-color-secondary">your account</span>
</h2>
<p class="text-color-third text-md font-thin text-center">
    Simply enter your email and password to log in
</p>

        <div class="flex justify-center mt-5">
            <div class="w-full max-w-[500px] py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">


                <form method="POST" action="{{ route('admin.login') }}" class=" w-full relative  mx-auto">
                    <!-- <div class="ellipse-yellow top-[100px] left-[100px]"></div>
                <div class="ellipse-blue bottom-[50px] top-auto left-auto right-[50px]"></div> -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    @csrf
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="email">E-mail <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="email" value="{{ old('email') }}" type="email"
                               name="email" required
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('email')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="flex flex-col">
                            <label class="text-color-primary font-semibold text-md my-1" for="password">Password <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="password" required type="password" value=""
                                 name="password"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md">
                            @error('password')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-center mt-4">

                        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            href="{{ route('admin.password.request') }}">
                            {{ __('forgot password?') }}
                        </a>

                        <button type="submit"
                            class="ms-3  rounded-md action-button w-fit font-medium text-lg my-8 p-2 px-5">
                            {{ __('Login') }}</button>

                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection