@extends('admin.layouts.app')
@section('content')
    <div class="main mx-auto  p-4 w-full bg-color-primary">
        <div class="section  relative overflow-y-visible sm:rounded-lg bg-[var(--first)] text-color-primary">

            <div class="flex justify-between  p-4 py-8 ">
                <div class="flex gap-5">
                    <h2 class="md:text-3xl text-2xl text-start font-bold heading text-logo-color-primary">Website <span
                            class=" text-logo-color-secondary">settings</span></h2>
                </div>
            </div>
            <div class="alert text-green-500 w-full text-center"> {{ session('success') ?? '' }} </div>
            <form action="{{ route('admin.setting.update') }}" method="post" class="p-6">
                @csrf

                <div class="section">
                    <h2 class="text-color-third text-xl font-semibold my-2">Website information </h2>
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteName"> Website name <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="websiteName" type="text" value="{{ old('websiteName', $setting->websiteName) }}"
                                required name="websiteName"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('websiteName')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="websiteUrl">Website url<sup
                                    class="text-red-500">*</sup> </label>
                            <input id="websiteUrl" type="text" value="{{ old('websiteUrl', $setting->websiteUrl) }}"
                                required name="websiteUrl"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('websiteUrl')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteLogo"> Website Logo <sup
                                    class="text-red-500">*</sup> </label>
                            <textarea id="websiteLogo" required name="websiteLogo"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('websiteLogo', $setting->websiteLogo) }}</textarea>
                            @error('websiteLogo')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>


                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteType"> Website Type <sup
                                    class="text-red-500">*</sup> </label>
                            <select id="websiteType" type="text" required name="websiteType"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option {{ $setting->websiteType == 1 ? 'selected' : '' }} value="1">Both</option>
                                <option {{ $setting->websiteType == 2 ? 'selected' : '' }} value="2">Company Listing</option>
                                <option {{ $setting->websiteType == 3 ? 'selected' : '' }} value="3">Private Listing</option>
                            </select>
                            @error('websiteType')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteTheme"> Website Theme <sup
                                    class="text-red-500">*</sup> </label>
                            <select id="websiteTheme" type="text" required name="websiteTheme"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option {{ $setting->websiteTheme == 1 ? 'selected' : '' }} value="1">Light</option>
                                <option {{ $setting->websiteTheme == 2 ? 'selected' : '' }} value="2">Dark</option>
                                <option {{ $setting->websiteTheme == 3 ? 'selected' : '' }} value="3">Both</option>
                            </select>
                            @error('websiteTheme')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>



                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="useEventType">Use Event Type <sup
                                    class="text-red-500">*</sup> </label>
                            <select id="useEventType" type="text" required name="useEventType"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option selected disabled>Select</option>
                                <option {{ $setting->useEventType == 1 ? 'selected' : '' }} value="1">yes</option>
                                <option {{ $setting->useEventType == 0 ? 'selected' : '' }} value="0">no</option>
                            </select>
                            @error('useEventType')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="useCategoryCounter">Use Category
                                Counter <sup class="text-red-500">*</sup> </label>
                            <select id="useCategoryCounter" type="text" required name="useCategoryCounter"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option selected disabled>Select</option>
                                <option {{ $setting->useCategoryCounter == 1 ? 'selected' : '' }} value="1">yes</option>
                                <option {{ $setting->useCategoryCounter == 0 ? 'selected' : '' }} value="0">no</option>
                            </select>
                            @error('useCategoryCounter')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>


                    </div>
                </div>



                <div class="section  mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Website meta information </h2>

                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteBrand"> Website brand <sup
                                    class="text-red-500">*</sup> </label>
                            <textarea id="websiteBrand" rows="1" required name="websiteBrand"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('websiteBrand', $setting->websiteBrand) }}</textarea>
                            @error('websiteBrand')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>


                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteTitle"> Website title <sup
                                    class="text-red-500">*</sup> </label>
                            <textarea id="websiteTitle" rows="1" required name="websiteTitle"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('websiteTitle', $setting->websiteTitle) }}</textarea>
                            @error('websiteTitle')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteTag"> Website tags <sup
                                    class="text-red-500">*</sup> </label>
                            <textarea id="websiteTag" rows="1" required name="websiteTag"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('websiteTag', $setting->websiteTag) }}</textarea>
                            <p class="text-sm text-color-third"> <i class="fa-light fa-circle-info"></i> use comma to
                                separate tags</p>
                            @error('websiteTag')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>


                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteDescription"> Website
                                description <sup class="text-red-500">*</sup> </label>
                            <textarea rows="3" id="websiteDescription" required name="websiteDescription"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('websiteDescription', $setting->websiteDescription) }}</textarea>
                            @error('websiteDescription')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>


                </div>






                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Website Text </h2>

                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteLogo"> Hero Text <sup
                                    class="text-red-500">*</sup> </label>
                            <textarea id="heroText" required name="heroText" rows="6"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('heroText', $setting->heroText) }}</textarea>
                            @error('heroText')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="companyHeadlineText">Company
                                Headline Text <sup class="text-red-500">*</sup> </label>
                            <textarea id="companyHeadlineText" required name="companyHeadlineText" rows="2"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('companyHeadlineText', $setting->companyHeadlineText) }}</textarea>
                            @error('companyHeadlineText')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="privateHeadlineText">Private
                                Headline Text <sup class="text-red-500">*</sup> </label>
                            <textarea id="privateHeadlineText" required name="privateHeadlineText" rows="2"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">{{ old('privateHeadlineText', $setting->privateHeadlineText) }}</textarea>
                            @error('privateHeadlineText')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>

                    </div>



                </div>
                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Fontawesome </h2>
                    <div class="grid  grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="websiteFontawesomeLink"> Kit url
                                <sup class="text-red-500">*</sup> </label>
                            <input id="websiteFontawesomeLink" type="text"
                                value="{{ old('websiteFontawesomeLink', $setting->websiteFontawesomeLink) }}" required
                                name="websiteFontawesomeLink"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('websiteFontawesomeLink')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Google api </h2>
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="googleApiKey"> Google Api Key
                                <sup class="text-red-500">*</sup> </label>
                            <input id="googleApiKey" type="text" value="{{ old('googleApiKey', $setting->googleApiKey) }}"
                                required name="googleApiKey"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('googleApiKey')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="googleMapId"> Google map id <sup
                                    class="text-red-500">*</sup> </label>
                            <input id="googleMapId" type="text" value="{{ old('googleMapId', $setting->googleMapId) }}"
                                required name="googleMapId"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('googleMapId')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Secure Payments </h2>
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="securePayment"> Secure Payment
                                <sup class="text-red-500">*</sup> </label>
                            <select id="securePayment" type="text" required name="securePayment"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option selected disabled>Select</option>
                                <option {{ $setting->securePayment == 1 ? 'selected' : '' }} value="1">yes</option>
                                <option {{ $setting->securePayment == 0 ? 'selected' : '' }} value="0">no</option>
                            </select>
                            @error('securePayment')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="securePaymentLink"> Secure
                                Payment link </label>
                            <input id="googleMapId" type="text"
                                value="{{ old('securePaymentLink', $setting->securePaymentLink) }}" name="securePaymentLink"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('securePaymentLink')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">MitID details </h2>
                    <div class="grid md:grid-cols-3 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="mitidVerification"> Enable MitID
                                Verification <sup class="text-red-500">*</sup> </label>
                            <select id="mitidVerification" type="text" required name="mitidVerification"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                                <option {{ $setting->mitidVerification == 1 ? 'selected' : '' }} value="1">yes</option>
                                <option {{ $setting->mitidVerification == 0 ? 'selected' : '' }} value="0">no</option>
                            </select>
                            @error('mitidVerification')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="mitidLoginCount">Set MitID Login
                                Times</label>
                            <input id="mitidLoginCount" type="text"
                                value="{{ old('mitidLoginCount', $setting->mitidLoginCount) }}" required
                                name="mitidLoginCount"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('mitidLoginCount')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="mitidLoginDay">Set MitID Timeout
                                (day) </label>
                            <input id="mitidLoginDay" type="text"
                                value="{{ old('mitidLoginDay', $setting->mitidLoginDay) }}" required name="mitidLoginDay"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('mitidLoginDay')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="mitidCriiptoDomain"> MitID
                                Criipto Domain </label>
                            <input id="mitidCriiptoDomain" type="text"
                                value="{{ old('mitidCriiptoDomain', $setting->mitidCriiptoDomain) }}"
                                name="mitidCriiptoDomain"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('mitidCriiptoDomain')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="mitidCriiptoClient">MitID Criipto
                                Client Id</label>
                            <input id="mitidCriiptoClient" type="text"
                                value="{{ old('mitidCriiptoClient', $setting->mitidCriiptoClient) }}"
                                name="mitidCriiptoClient"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('mitidCriiptoClient')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="section mt-8">
                    <h2 class="text-color-third text-xl font-semibold my-2">Stripe Details </h2>
                    <div class="grid md:grid-cols-2 grid-cols-1 gap-10">
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium  text-md my-1" for="stripeSecretKey"> Stripe
                                Secret key </label>
                            <input id="stripeSecretKey" type="text"
                                value="{{ old('stripeSecretKey', $setting->stripeSecretKey) }}" name="stripeSecretKey"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('stripeSecretKey')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                        <div class="flex flex-col">
                            <label class="text-color-third font-medium text-md my-1" for="stripePublicKey">Stripe
                                Public key</label>
                            <input id="stripePublicKey" type="text"
                                value="{{ old('stripePublicKey', $setting->stripePublicKey) }}" name="stripePublicKey"
                                class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1   p-2 rounded-md ">
                            @error('stripePublicKey')
                                <div class="alert text-red-500"> {{ $message }} </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="w-full flex justify-start my-3">
                    <button type="submit" class="confirm-btn action-button px-4 py-2 rounded-md">
                        update settings
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection