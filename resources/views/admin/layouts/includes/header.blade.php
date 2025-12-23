<nav class="bg-white  sticky top-0 z-10">
    <div class="flex flex-wrap items-center justify-between mx-auto p-4">

      
        <div class="flex">
            <div class="hidden  items-center justify-center px-3 header-logo logo-container">
                 @include('components.logo')
            </div>
             
            <button class="toggleSidebar">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>

       


        <div class="flex items-center gap-5">
         
            <button   onclick="window.location.href='{{ route('admin.profile.edit') }}'" id="userMenuButton" class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                {{-- <i class="fas fa-user-circle fa-2x"></i> --}}
                @if(file_exists(public_path('storage/user/' .  (auth('admin')->user()->profilePicture??'no_user.jpg'))))
                <img class="w-10 h-10 block m-auto rounded-full border border-[var(--fourth-color)] object-cover bg-[#f9f9f9]"
                    src="{{ auth('admin')->user()->profilePicture ? asset('storage/user/' . auth('admin')->user()->profilePicture) : asset('storage/user/no_user.jpg') }}"
                    alt="" />
                    @else
                    <span class="w-10 h-10 flex justify-center items-center ">
                         <i class="fa-solid text-logo-color-secondary  fa-face-smile-hearts text-3xl "></i>
                   </span>
                   @endif

                <span class="mr-2"> &nbsp {{ Auth::guard('admin')->user()->name }}</span>
            </button>

        </div>

    </div>
</nav>
