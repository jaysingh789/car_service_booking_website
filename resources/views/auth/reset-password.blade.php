@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">

        <div class="flex justify-center mt-5">
            <div class="w-full max-w-[500px] py-10 rounded-xl md:p-10 p-4  bg-[var(--first)]">

                <form method="POST" action="{{ route('password.store') }}" class=" w-full relative  mx-auto">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('email')" />
                        <x-text-input id="email"
                            class="block form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md "
                            type="email" name="email" :value="old('email', $request->email)" required autofocus
                            autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('password')" />
                        <x-text-input id="password"
                            class="block form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md "
                            type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <x-input-label for="password_confirmation" :value="__('confirm password')" />
                        <x-text-input id="password_confirmation"
                            class="block form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md "
                            type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit"
                            class="ms-3 rounded-md action-button w-fit font-medium text-lg my-8 p-2 px-5">{{__('set password') }}</button>


                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection