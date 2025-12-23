<section>
    <header>

        <h2 class="text-xl   font-semibold heading text-color-third">
            Opdater adgangskode
        </h2>
       
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Sørg altid for, at din konto har en sikker adgangskode der er tilfældig blanding af tegn, tal samt store og små bogstaver, og over 8 karakterer lang.') }}
        </p>
    </header>
    <form method="post" action="{{ route('admin.profile.password') }}" class="mt-6 space-y-6" id="password-update-form">
        @csrf
       

        <div class="form-group">
            <div class="flex flex-col">
                <label class="text-color-primary font-semibold text-md my-1" for="current_password">Current password</label>
                <input id="current_password" type="password" 
                     name="current_password"
                    class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1 py-2 p-2 rounded-md ">
                @error('current_password')
                    <div class="alert text-red-500"> {{ $message }} </div>
                @enderror
            </div>
        </div>


        <div class="form-group">
            <div class="flex flex-col">
                <label class="text-color-primary font-semibold text-md my-1" for="password">Password</label>
                <input id="password" type="password" 
                     name="password"
                    class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1 py-2 p-2 rounded-md">
                @error('password')
                    <div class="alert text-red-500"> {{ $message }} </div>
                @enderror
            </div>
        </div>


        <div class="form-group">
            <div class="flex flex-col">
                <label class="text-color-primary font-semibold text-md my-1" for="password_confirmation"> Confirm Password</label>
                <input id="password_confirmation" type="password" 
                    oninvalid="this.setCustomValidity('Du skal udfylde dette felt')" name="password_confirmation"
                    class="form-input focus:ring-[var(--input-border-focus)]  border-transparent my-1  py-2 p-2 rounded-md">

                @error('password_confirmation')
                    <div class="alert text-red-500"> {{ $message }} </div>
                @enderror
            </div>
        </div>


        <div class="flex items-center gap-4">

            <button type="submit" class="action-button rounded-lg p-2 px-10"> Opdater adgangskode</button>
          
            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600"
                >{{ __('Adgangskode opdateret') }}</p>
            @endif
        </div>


    
       
    </form>

    <script>


$(document).ready(function() {
        // Initialize validation
        $("#password-update-form").validate({
            errorClass: "text-red-500 text-sm", // Error message styling
            validClass: "border-gray-400",
            onkeyup: function(element) {
                $(element).valid();
            }, // Validate on keyup (typing)
            onfocusout: function(element) {
                $(element).valid();
            }, // Validate on blur (focus out)

            // Error message placement
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },

            // Field styling on validation
            highlight: function(element) {
                $(element).addClass("border-red-500").removeClass("border-gray-400");
            },
            unhighlight: function(element) {
                $(element).removeClass("border-red-500").addClass("border-gray-400");
            },

            rules: {
            current_password: {
                required: true,
            },
            password: {
                required: true,
                minlength: 8,
            },
            password_confirmation: {
                required: true,
                equalTo: "#password", // Must match the "password" field
            },
        },
        messages: {
            current_password: {
                required: "Please enter your current password.",
            },
            password: {
                required: "Please enter a new password.",
                minlength: "Your password must be at least 8 characters long.",
            },
            password_confirmation: {
                required: "Please confirm your new password.",
                equalTo: "Passwords do not match.",
            },
        },

        });
    });

    </script>
  
</section>
