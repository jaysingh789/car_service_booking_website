@extends('admin.layouts.app')
@section('content')

        <div class=" mx-auto p-4  space-y-6 bg-color-primary ">
            <div class="   relative rounded-xl bg-[var(--first)] p-4">

                <div class=" w-full">
                    @include('admin.profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="  mt-3 relative rounded-xl bg-[var(--first)] p-4 ">
                <div class="max-w-xl">
                    @include('admin.profile.partials.update-password-form')
                </div>
            </div>

        </div>

@endsection
