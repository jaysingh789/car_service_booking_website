<section class="sidebar bg-white min-h-screen sticky top-0 ">
    <div class="flex  items-center justify-center p-4 logo-container">
        @include('components.logo')
    </div>
    <div class="menu-links p-5">
        <ul class="mt-5">
            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md   text-color-primary hover:text-white {{request()->routeIs('admin.dashboard') ? 'bg-logo-color-secondary opacity-90 text-white' : ''}}">
                <a href="{{route('admin.dashboard')}}" class="flex flex-row items-center gap-3 font-light text-md  "><i
                        class="fa-light fa-house fa-lg" style="width:25px;"></i><span>Dashboard</span></a>
            </li>
            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.bookings') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.bookings')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-server fa-lg" style="width:25px;"></i><span>Bookings</span></a>
            </li>

             <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.bookings.calendar') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.bookings.calendar')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-calendar fa-lg" style="width:25px;"></i><span>Calendar view</span></a>
            </li>

           {{-- 
            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{(request()->routeIs('time-slots.index')) ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('time-slots.index')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-clock fa-lg" style="width:25px;"></i><span>Manage time slots</span></a>
            </li> --}}
            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{(request()->routeIs('admin.calendar')) ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.calendar')}}"
                    class="flex flex-row items-center gap-3 text-md font-light"><i class="fa-light fa-calendar fa-lg"
                        style="width:25px;"></i><span>Manage slots</span></a>
            </li>

              <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.serviceMenu') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.serviceMenu')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-bars fa-lg" style="width:25px;"></i><span>Service Menu</span></a>
            </li>

            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.serviceSubMenu') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.serviceSubMenu')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-bars fa-lg" style="width:25px;"></i><span>Service Sub-menu</span></a>
            </li>


            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.service') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.service')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-server fa-lg" style="width:25px;"></i><span>Services</span></a>
            </li>

              <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.carmaker') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.carmaker')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-list fa-lg" style="width:25px;"></i><span>Car maker</span></a>
            </li>

             <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.carmodel') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.carmodel')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-car fa-lg" style="width:25px;"></i><span>Car model</span></a>
            </li>

            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.admins') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.admins')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-users fa-lg" style="width:25px;"></i><span>Admins</span></a>
            </li>

            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white {{request()->routeIs('admin.profile.edit') ? 'bg-logo-color-secondary opacity-90  text-white' : ''}}">
                <a href="{{route('admin.profile.edit')}}" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-user fa-lg" style="width:25px;"></i><span>Admin profile</span></a>
            </li>

            <li onclick="this.querySelector('a').click()"
                class="cursor-pointer hover:shadow-sm p-2 rounded-md    text-color-primary hover:text-white "> <a
                    href="javascript:void(0)" id="logout" class="flex flex-row items-center gap-3 text-md font-light"><i
                        class="fa-light fa-left-from-bracket fa-lg" style="width:25px;"></i> <span>Log out</span> </a>
                <form action="{{ route('admin.logout') }}" id="logout-form" method="POST" class="hidden">
                    @csrf
                </form>
            </li>
        </ul>
        <div class="flex md:hidden gap-2 justify-center w-full mt-5">
            <button
                class="toggleSidebar flex flex-row items-center justify-center gap-3 text-md font-light text-color-primary  hover:text-white">
                <i class="fa-light fa-circle-xmark"></i><span>Close</span>
            </button>
        </div>
    </div>
</section>
<script>
    $('#logout').click(function () {
        $('#logout-form').submit();
    })
</script>