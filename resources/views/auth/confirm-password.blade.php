@extends('layouts.app')
@section('content')
    <div class="main mx-auto w-full max-w-screen-xl p-4 py-10">
    <div class="xl:w-1/3 md:1/2 w-full  mx-auto bg-[var(--first)] p-10 rounded-xl ">
        <div class="mb-4 text-sm text-gray-600">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('password')" class="!border-[#fff] focus:border-[#666666]" />
                <x-text-input id="password" class="block form-input focus:ring-[var(--input-border-focus)]  my-1 border-transparent p-2 rounded-md "
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div class="flex justify-end mt-4">
                <x-primary-button>
                    {{ __('Confirm') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection
