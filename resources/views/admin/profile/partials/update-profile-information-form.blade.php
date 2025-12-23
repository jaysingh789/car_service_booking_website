<section>


    <div class="flex items-center gap-4">
        @if (session('error'))
            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                class="text-sm text-center w-full text-red-600">{{ session('error') }}</p>
        @endif
    </div>

    <form method="post" id="profileForm" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}"
        class="space-y-3 w-full">


        @csrf

        @method('patch')
        <div class="flex gap-4">
            <header>
                <h2 class="md:text-3xl text-2xl text-center font-bold heading  text-logo-color-primary">
                    Profile  <span
                            class="text-logo-color-secondary"> information</span>
                </h2>
            </header>

            <div class="form-group text-center ">
                @if(file_exists(public_path('storage/user/' .  (auth('admin')->user()->profilePicture??'no_user.jpg'))))
                <img id="profileImagePreview" class="w-16 h-16 block m-auto rounded-full border border-[var(--fourth-color)] object-cover bg-[#f9f9f9]"
                src="{{ auth('admin')->user()->profilePicture ? asset('storage/user/' . auth('admin')->user()->profilePicture) : asset('storage/user/no_user.jpg') }}"
                alt="Profile Picture" />
                @else
                <span class="w-16 h-16 flex justify-center items-center ">
                     <i class="fa-solid text-logo-color-secondary  fa-face-smile-hearts text-5xl "></i>
               </span>
               @endif
            

                <label class="text-color-primary cursor-pointer underline  font-normal text-sm text-center my-1"
                    for="profilePicture"> Change Photo </label>
                <input id="profilePicture" type="file" name="profilePicture" class="hidden">
                @error('profilePicture')
                    <div class="alert text-red-500"> {{ $message }} </div>
                @enderror
            </div>
            
          
        </div>




        <hr>
        <div class="grid md:grid-cols-2 grid-cols-1 gap-2 ">
            <div class="form-group">
                <div class="flex flex-col">
                    <label class="text-color-primary font-semibold text-md my-1" for="firstName"> Name<sup
                            class="text-red-500">*</sup></label>
                    <input id="name" required type="text"
                        value="{{ old('name', auth('admin')->user()->name) }}"
                         name="name"
                        class=" my-1 form-input focus:ring-[var(--input-border-focus)]  border-transparent py-2 p-2 rounded-md   ">
                    @error('name')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
            </div>


            <div class="form-group">
                <div class="flex flex-col">
                    <label class="text-color-primary font-semibold text-md my-1" for="email"> e-mail adresse<sup
                            class="text-red-500">*</sup> </label>
                    <input id="email" value="{{ old('email', auth('admin')->user()->email) }}" type="email" 
                         name="email" required
                        class="my-1 py-2 p-2 rounded-md form-input focus:ring-[var(--input-border-focus)]  border-transparent">
                    @error('email')
                        <div class="alert text-red-500"> {{ $message }} </div>
                    @enderror
                </div>
            </div>

            
   
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="action-button block rounded-lg p-2  px-10"> Save</button>
           
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                    class="text-sm text-green-600">{{ __('Profil opdateret') }}</p>
            @endif
        </div>
    </form>
</section>

<script>
    document.getElementById('profilePicture').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImagePreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>


<script>
    $(document).ready(function() {
        // Initialize validation
        $("#profileForm").validate({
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
                name: {
                    required: true,
                    minlength: 2,
                    maxlength: 50
                },
                email: {
                    required: false,
                    minlength: 2,
                    maxlength: 100
                },
            },
            messages: {
                name: {
                    required: "Name is required.",
                    minlength: "Name must be at least 2 characters long.",
                    maxlength: "Name cannot exceed 50 characters."
                },
                email: {
                    required: "Email is required.",
                    minlength: "Email must be at least 2 characters long.",
                    maxlength: "Email cannot exceed 50 characters."
                },
            }

        });
    });
</script>
