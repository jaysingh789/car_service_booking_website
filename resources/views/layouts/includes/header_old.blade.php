<nav class="bg-color-primary border-[var(--fourth-color)] d:bg-gray-900 sticky top-0 z-50">
    <div class="navbar-div max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <div class="flex items-center justify-between md:w-auto  w-full gap-4 ">
            <div class="logo-container min-w-[45px] min-h-[45px]">

                <div class="md:flex hidden">
                    <a href="/" class="flex items-center justify-start">
                        {!! generalSetting('websiteLogo') !!}
                    </a>
                </div>
            </div>

            <div class="logo-container md:hidden flex">
                <a href="/" class="flex items-center justify-start">
                    {!! generalSetting('websiteLogo') !!}
                </a>

            </div>
            {{-- <form action="{{ route('bookmark-desk') }}"
                class="hidden  bg-color-primary p-2 md:w-1/3 w-1/2 md:rounded-full rounded-lg shadow-md">
                <div class="flex">
                    <!-- Free Text Search Box -->
                    <div class="relative w-full">
                        <input type="text" name="search" required value="{{ request('search') }}"
                            placeholder="{{__('search for products or categories')}}"
                            class="block text-color-third  w-full pr-10 pl-4 py-2 sm:text-base border-0  rounded-l-md outline-none focus:ring-0 ">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fa-light fa-search text-color-third text-lg"></i>
                        </div>
                    </div>
                </div>
                <button class="hidden" type="submit"></button>
            </form> --}}
            @auth

                <button id="menu-button" data-collapse-toggle="navbar-default" data-tooltip-title=""
                    title="{{ auth()->user()->userName }}"
                    class="flex md:hidden items-center   text-gray-500 hover:text-gray-700 focus:outline-none">
                    @if (file_exists(public_path('storage/user/' . (auth()->user()->profilePicture ?? 'no_user.jpg'))))
                        <img class="w-[45px] h-[45px] block m-auto rounded-full border border-[var(--fourth-color)] object-cover bg-[#f9f9f9]"
                            src="{{ auth()->user()->profilePicture ? asset('storage/user/' . auth()->user()->profilePicture) : asset('storage/user/no_user.jpg') }}"
                            alt="" />
                    @else
                        <span class="w-[45px] h-[45px] flex justify-center items-center ">
                            <i class="fa-solid text-logo-color-secondary  fa-face-smile-hearts text-3xl "></i>
                        </span>
                    @endif

                </button>
            @else
                <div class="flex md:hidden flex-row gap-2">

                    {{-- <a href="javascript:void(0)" data-tooltip-title title="Set filter"
                        class="openFilterModal sm:block md:hidden   hidden   text-center py-2 px-3 text-lg w-[40px] h-[40px] font-light rounded-full hover:bg-[--third-color]  bg-gray-100 text-gray-800">
                        <i class="fa-light fa-filter text-lg"></i>
                    </a> --}}


                    <button data-collapse-toggle="navbar-default" type="button" id="menu-button"
                        class="flex items-center justify-center text-center py-2 px-3 text-lg w-[45px] h-[45px] font-light rounded-full bg-color-third text-color-third"
                        aria-controls="navbar-default" aria-expanded="false">
                        <i class="fa-light fa-bars text-xl"></i>
                    </button>
                </div>

            @endauth
        </div>
        <!-- Search Box Container -->
        {{-- <form action="{{ route('bookmark-desk') }}"
            class=" md:inline hidden bg-color-third p-2 md:w-1/3 xl:w-1/2 w-full md:rounded-full  rounded-lg shadow-md">
            <div class="flex">
                <!-- Free Text Search Box -->
                <div class="relative w-full">
                    <input type="text" name="search" required value="{{ request('search') }}"
                        placeholder="{{__('search for products or categories')}}"
                        class="text-color-third bg-color-third block w-full pr-10 pl-4 py-2 sm:text-base rounded-l-md outline-none  focus:ring-0 border-0">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none ">
                        <i class="fa-light fa-search text-color-third text-lg"></i>
                    </div>
                </div>
            </div>
            <button class="hidden" type="submit"></button>
        </form> --}}
        <div class="hidden w-full md:block md:w-auto" id="navbar-default">
            <ul
                class="font-normal flex flex-col p-4 md:p-0 mt-4 border  text-color-primary md:space-y-0 space-y-2 md:flex-row md:space-x-2 rtl:space-x-reverse md:mt-0 md:border-0">

                @auth
                    <li class="md:hidden sm:flex ">
                        <a href="{{ route('dashboard') }}"
                            class="block py-2 px-4 text-md font-light rounded-lg w-full md:rounded-full hover:opacity-70  bg-color-third">
                            <i class="fa-light fa-home"></i>
                            {{__('dashboard')}}</a>
                    </li>
             
                @endauth



                @if(generalSetting('websiteTheme') == 3)
                    @php $theme = $_COOKIE['theme'] ?? 'light' @endphp
                    <a href="javascript:void(0)" data-tooltip-title title="{{__('set light mode')}}"
                        class="{{$theme == 'dark' ? 'md:flex' : 'hidden'}} toggleTheme  light-mode cursor-pointer md:items-center md:justify-center md:text-center py-2 md:px-3 px-4 md:text-lg text-md md:w-[45px] md:h-[45px] w-full font-light md:rounded-full rounded-lg bg-color-third hover:opacity-70">
                        <i class="themeIcon fa-light fa-sun text-lg"></i>
                        <span class="themeText md:hidden">&nbsp;&nbsp;{{__('set light mode')}}</span>
                    </a>

                    <a href="javascript:void(0)" data-tooltip-title title="{{__('set dark mode')}}"
                        class="{{$theme == 'light' ? 'md:flex' : 'hidden'}} toggleTheme dark-mode  cursor-pointer md:items-center md:justify-center md:text-center py-2 md:px-3 px-4 md:text-lg text-md md:w-[45px] md:h-[45px] w-full font-light md:rounded-full rounded-lg bg-color-third hover:opacity-70">
                        <i class="fa-light themeIcon fa-moon text-lg"></i>
                        <span class="themeText md:hidden">&nbsp;&nbsp;{{__('set dark mode')}}</span>
                    </a>
                @endif

       
                <li>
                    <a href="{{route('dashboard.domain.create',[getDefaultDomain()->domain_group_id??0])}}" data-tooltip-title title="{{__('add domain')}}"
                        class="md:flex block  md:items-center md:justify-center py-2 px-4 text-md font-light rounded-lg md:w-[45px] md:h-[45px]  hover:opacity-70 md:rounded-full bg-color-third  ">
                        <i class="fa-light fa-square-plus text-lg"></i>
                        <span class="md:hidden">&nbsp;&nbsp; {{__('add domain')}}</span>
                    </a>
                </li>

                <a href="{{route('how-to-use')}}"
                    class="block md:hidden  py-2 px-4 text-md font-light rounded-lg md:rounded-full hover:opacity-70  bg-color-third ">
                    <i class="fa-light fa-memo-circle-info text-lg"></i>&nbsp;&nbsp; {{__('how to use')}}
                </a>

                <a href="{{route('support')}}"
                    class="block md:hidden  py-2 px-4 text-md font-light rounded-lg md:rounded-full hover:opacity-70  bg-color-third">
                    <i class="fa-light fa-messages-question text-lg"></i>&nbsp;&nbsp; {{__('contact support')}}
                </a>

                <a href="{{route('about')}}"
                    class="block md:hidden py-2 px-4 text-md font-light rounded-lg md:rounded-full hover:opacity-70  bg-color-third">
                    <i class="fa-light fa-circle-info text-lg"></i>&nbsp;&nbsp; {{__('about')}}
                    {{generalSetting('websiteName')}}
                </a>
                @auth
                    <li class="md:hidden flex">
                        <button type="submit"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit(); clearLocalStorageOnLogout();"
                            href="#"
                            class=" w-full text-start block md:hidden py-2 px-4 text-md font-light rounded-lg md:rounded-full hover:bg-[--third-color] bg-color-third "
                            role="menuitem">
                            <i class="fas fa-sign-out-alt text-base"></i>&nbsp;&nbsp; {{__('logout')}}
                        </button>
                        <form action="{{ route('logout') }}" id="logout-form" method="POST" class="hidden">
                            @csrf
                        </form>
                    </li>
                    <li>
                        <div class="md:flex hidden  items-center py-1">

                            <div class="relative ">
                                <button id="userMenuButton" data-tooltip-title="" title="{{ auth()->user()->userName }}"
                                    class="flex items-center text-gray-500 hover:text-gray-700 focus:outline-none -mt-1">
                                    @if (file_exists(public_path('storage/user/' . (auth()->user()->profilePicture ?? 'no_user.jpg'))))
                                        <img class="w-[45px] h-[45px] block m-auto rounded-full border border-[var(--fourth-color)] object-cover bg-[#f9f9f9]"
                                            src="{{ auth()->user()->profilePicture ? asset('storage/user/' . auth()->user()->profilePicture) : asset('storage/user/no_user.jpg') }}"
                                            alt="" />
                                    @else
                                        <span class="w-[45px] h-[45px] flex justify-center items-center ">
                                            <i class="fa-solid text-logo-color-secondary  fa-face-smile-hearts text-3xl "></i>
                                        </span>
                                    @endif

                                </button>
                                <!-- Dropdown Menu -->
                                <div id="userDropdown"
                                    class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-color-primary text-color-primary ring-1 ring-black ring-opacity-5 hidden"
                                    role="menu" aria-orientation="vertical" aria-labelledby="userMenuButton">
                                    <a href="{{ route('dashboard') }}"
                                        class="block px-4 py-2 text-base  hover:bg-[--third-color]" role="menuitem">
                                        <i class="fa-light fa-home text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('dashboard')}}
                                    </a>
                                    <a href="{{ route('dashboard.domain') }}"
                                        class="block px-4 py-2 text-base  hover:bg-[--third-color]" role="menuitem">
                                        <i class="fa-light fa-list text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('domains')}}
                                    </a>
                               
                                    <a href="{{ route('how-to-use') }}"
                                        class="block px-4 py-2 text-base  hover:bg-[--third-color]" role="menuitem">
                                        <i class="fa-light fa-memo-circle-info text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('how to use')}}
                                    </a>
                                    <a href="{{ route('support') }}"
                                        class="block px-4 py-2 text-base  hover:bg-[--third-color]" role="menuitem">
                                        <i class="fa-light fa-messages-question text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('contact support')}}
                                    </a>
                                    <a href="{{ route('about') }}"
                                        class="block px-4 py-2 text-base  hover:bg-[--third-color]" role="menuitem">
                                        <i class="fa-light fa-circle-info text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('about')}}
                                        {{generalSetting('websiteName')}}
                                    </a>
                                    <a href="/terms/" class="block px-4 py-2 text-base  hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i class="fa-light fa-file-lines text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('terms')}}
                                    </a>
                                    <a href="/privacy/" class="block px-4 py-2 text-base  hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i class="fa-light fa-file-lines text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('privacy')}}
                                    </a>
                                    <button type="submit"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit(); clearLocalStorageOnLogout();"
                                        href="#"
                                        class="block w-full text-start px-4 py-2 text-base hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i class="fa-light fa-sign-out-alt text-lg"
                                            style="min-width:25px;"></i>&nbsp;&nbsp;{{__('logout')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>
                @else
                    <li>
                        <a href="javascript:void(0)"
                            class="openLoginModal block py-2 px-4 text-md font-light rounded-lg md:rounded-full bg-color-third text-color-third md:items-center md:justify-center  md:h-[45px]">
                            <i class="fa-light fa-arrow-right-to-bracket text-lg"></i>&nbsp;&nbsp;{{__('login')}}
                        </a>
                    </li>
                    {{-- <li>
                        <a href="#"
                            class="block  text-center py-2 px-3 text-lg  w-[40px] h-[40px] font-light rounded-full hover:bg-[--third-color] bg-gray-100 text-gray-800">
                            <i class="fa-light fa-bars text-xl"></i>
                        </a>
                    </li> --}}
                    <li>
                        <div class="md:flex hidden items-center">
                            <div class="relative ">
                                <a href="javascript:void(0)" id="userMenuButton"
                                    class="block text-center py-2 px-3 text-lg  w-[40px] h-[40px] font-light rounded-full bg-color-third text-color-third ">
                                    <i class="fa-light fa-bars text-xl"></i>
                                </a>
                                <!-- Dropdown Menu -->
                                <div id="userDropdown"
                                    class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-color-primary text-color-primary ring-1 ring-black ring-opacity-5 hidden"
                                    role="menu" aria-orientation="vertical" aria-labelledby="userMenuButton">
                                    <a href="{{route('how-to-use')}}"
                                        class="block px-4 py-2 space-x-2 text-base border-b border-gray-300  hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i class="fa-light fa-memo-circle-info text-lg"></i><span>{{__('how to use')}}
                                        </span>
                                    </a>

                                    <!--<a href="/terms/" class="block px-4 py-2 space-x-2 text-base border-b border-gray-300  text-gray-700 hover:bg-[--third-color]" role="menuitem">
                                                <i class="fa-light fa-file-lines text-lg"></i><span>Brugervilkår</span>
                                            </a>
                                            <a href="/privacy/" class="block px-4 py-2 space-x-2 text-base border-b border-gray-300  text-gray-700 hover:bg-[--third-color]" role="menuitem">
                                                <i class="fa-light fa-file-lines text-lg"></i><span>Privatliv</span>
                                            </a>-->

                                    <a href="{{route('support')}}"
                                        class="block px-4 py-2 space-x-2 text-base border-b border-gray-300hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i
                                            class="fa-light fa-messages-question text-lg"></i><span>{{__('contact support')}}</span>
                                    </a>
                                    <a href="{{route('about')}}"
                                        class="block px-4 py-2 space-x-2 text-base  border-gray-300 hover:bg-[--third-color]"
                                        role="menuitem">
                                        <i class="fa-light fa-circle-info text-lg"></i> <span>{{__('about')}}
                                            {{generalSetting('websiteName')}}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<script>
    $('#menu-button').click(function () {
        $('#navbar-default').toggleClass('hidden block')
    })
</script>