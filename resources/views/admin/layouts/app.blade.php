<!DOCTYPE html>
<html lang="da">

<head>
    <meta charset="UTF-8">
    <link href="{{ asset('/cropperjs-main/dist/cropper.css') }}" rel="stylesheet">
    <script src="{{ asset('/cropperjs-main/dist/cropper.js') }}"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link id="themeStylesheet" rel="stylesheet" href="{{asset('css/light.css')}}">

    <style type="text/tailwindcss">
        @import url("https://fonts.googleapis.com/css2?family=Geologica:wght@100..900&display=swap");

        @layer utilities {
            * {
                box-sizing: border-box !important;
                font-family: Geologica, sans-serif !important;
            }
        }
    </style>

    {{-- <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script> --}}
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    {{-- 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script> --}}

    <script src="https://kit.fontawesome.com/38b4fa35e3.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    {{-- <!-- Add Croppie CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.2/croppie.min.css" />

<!-- Add Croppie JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.2/croppie.min.js"></script>
 --}}

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    {{-- <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.3/jquery.validate.min.js"></script> --}}



    <style>
        .fa-classic,
        .fa-light,
        .fa-regular,
        .fa-solid,
        .fa-thin,
        .fal,
        .far,
        .fas,
        .fat,
        .fa-brands {
            font-family: "Font Awesome 6 Pro" !important;
        }




        #global-tooltip {
            position: absolute;
            background: rgba(255, 255, 255, 0.7);
            color: #000;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            z-index: 9999;
            pointer-events: none;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
    <script src="https://js.stripe.com/v3/"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title> Admin dashboard</title>
</head>

<body class="bg-gray-100 ">
{{-- 
    <div class="container-fluid flex">


        <div class="sidebar-container md:relative fixed z-100 top-0 left-0 w-64 z-50">

            <!-- sidebar start -->
            @include('admin.layouts.includes.sidebar')
            <!-- sidebar end -->
        </div>


        <div id="dashboard" class="content-container flex-1 flex-col">
            <!-- header start -->
            @include('admin.layouts.includes.header')
            <!-- header end -->

            <!-- main body content start -->
            @yield('content')
            <!-- main body content end -->

            <!-- footer start -->
            @include('admin.layouts.includes.footer')
            <!-- footer end -->
        </div>

    </div> --}}


    <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <div class="sidebar-container w-64 md:flex-shrink-0 bg-white border-r border-gray-200 relative  z-50 ">
        @include('admin.layouts.includes.sidebar')
    </div>

    <!-- Dashboard -->
    <div id="dashboard" class="flex-1 md:ml-0 flex flex-col overflow-hidden content-container">
        <!-- Header -->
        <div class="flex-shrink-0">
            @include('admin.layouts.includes.header')
        </div>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <div class="flex-shrink-0">
            @include('admin.layouts.includes.footer')
        </div>
    </div>
</div>





<style>
    /* Toast Container */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Toast */
    .toast {
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        color: #fff;
        animation: slideIn 1s ease-out;
    }


    /* Success Toast */
    .toast-success {
        background-color: rgba(131, 211, 39, 0.7);
    }

    .toast-warning {
        background-color: rgba(255, 193, 7, 0.7);
    }

    .toast-error {
        background-color: rgba(252, 65, 84, 0.7);
    }
    .toast-message {
        flex: 1;
        margin-right: 10px;
        color:#fff;
        
    }
.toast-close,.toast-icon {
    cursor: pointer;
        margin-left: 10px;
        color: #fff;
        font-size: 16px;
    }

    /* Animation */
    @keyframes slideIn {
        from {
            opacity: 0;
            /* transform: translateX(100%); */
        }

        to {
            opacity: 1;
            /* transform: translateX(0); */
        }
    }
</style>

    <script>
        $('.toggleSidebar').click(function() {
            $('.sidebar-container').toggleClass('hidden block')
            if ($('.sidebar-container').hasClass('hidden')) {
                $('#dashboard').addClass('block');


                $('.header-logo').addClass('block').removeClass('hidden');
            } else {
                $('.header-logo').removeClass('block').addClass('hidden');

                // $('#dashboard').addClass('flex');
                // $('#dashboard').removeClass('block');

            }


            var window_width = $(window).width();
            if ((window_width < 950 && window_width>768) && $('.sidebar-container').hasClass('block')) {
                $('.dashboard-card-container').addClass('md:grid-cols-1');
            }
            if(window_width>950){
              //  $('.dashboard-card-container').addClass('md:grid-cols-2');
            }
        })

        $(window).on('resize', function() {
            var window_width = $(window).width();

            if (window_width < 950) {
                // $('.sidebar-container').addClass('hidden');
                // $('.header-logo').addClass('block').removeClass('hidden');
                // if ($('.sidebar-container').hasClass('hidden')) {
                //     $('#dashboard').addClass('block');
                // }
            } else {
                $('.sidebar-container').removeClass('hidden');
                $('.header-logo').removeClass('block').addClass('hidden');

                $('#dashboard').removeClass('block');
            }

           
        });

        // Initial check to apply styles on page load
        $(document).ready(function() {
            var window_width = $(window).width();

            if (window_width < 950) {
               $('.sidebar-container').toggleClass('hidden block')
            if ($('.sidebar-container').hasClass('hidden')) {
                $('#dashboard').addClass('block');


                $('.header-logo').addClass('block').removeClass('hidden');
            } else {
                $('.header-logo').removeClass('block').addClass('hidden');

                // $('#dashboard').addClass('flex');
                // $('#dashboard').removeClass('block');

            }
            } 
        });
    </script>

    <script>
        $(document).ready(function() {
            // Create tooltip container
            const tooltip = $('<div id="global-tooltip"></div>').appendTo('body').hide();

            // Show tooltip on hover
            $(document).on('mouseenter', '[title]', function() {
                const $this = $(this);
                const title = $this.attr('title');

                // Store title in data and clear the attribute to avoid default behavior
                $this.data('tooltip-title', title).removeAttr('title');

                // Show custom tooltip
                tooltip.text(title).fadeIn(200);
            });

            // Position tooltip with mouse movement
            $(document).on('mousemove', '[data-tooltip-title]', function(e) {
                tooltip.css({
                    top: e.pageY +20,
                    left: e.pageX -20 ,
                });
            });

            // Hide tooltip on mouse leave
            $(document).on('mouseleave', '[data-tooltip-title]', function() {
                const $this = $(this);
                $this.attr('title', $this.data('tooltip-title')); // Restore title attribute
                $this.removeData('tooltip-title'); // Remove stored title
                tooltip.hide();
            });
        });
    </script>


<script>
$(document).ready(function () {
    // When input, textarea, or select gets focus
    $(document).on("focus", "input, textarea, select", function () {
        $(this).css("border-color", "var(--input-border-focus)");
    });

    // When focus is lost (blur), reset to default only if not invalid
    $(document).on("blur", "input, textarea, select", function () {
        if (!$(this).hasClass("border-red-500")) { 
            $(this).css("border-color", "var(--input-border-default)");
        }
        else{
            $(this).css("border-color", "red");
        }
    });
});

</script>



<script>
    (function($) {
        $.toast = function(type, options) {
            const defaultSettings = {
                message: 'This is a toast message!',
                duration: 3000,
            };

            const settings = $.extend(defaultSettings, options);

            let $toastContainer = $('.toast-container');
            if ($toastContainer.length === 0) {
                $toastContainer = $('<div class="toast-container"></div>');
                $('body').append($toastContainer);
            }

            // Type-based styles and icons
            let toastClass, iconHtml;
            switch (type) {
                case 'success':
                    toastClass = 'toast-success';
                    iconHtml = '<i class="fas fa-check-circle"></i>';
                    break;
                case 'warning':
                    toastClass = 'toast-warning';
                    iconHtml = '<i class="fas fa-exclamation-triangle"></i>';
                    break;
                case 'error':
                    toastClass = 'toast-error';
                    iconHtml = '<i class="fas fa-times-circle"></i>';
                    break;
                default:
                    toastClass = 'toast-success';
                    iconHtml = '<i class="fas fa-info-circle"></i>';
            }

            const $toast = $(`
                <div class="toast ${toastClass}">
                    <span class="toast-icon">${iconHtml}</span>
                    <span class="toast-message">${settings.message}</span>
                    <span class="toast-close"><i class="fas fa-times"></i></span>
                </div>
            `);

            // Add toast to container
            $toastContainer.append($toast);

            // Auto-remove after duration
            const timeout = setTimeout(() => {
                $toast.fadeOut(300, function() {
                    $(this).remove();
                });
            }, settings.duration);

            // Manual close
            $toast.find('.toast-close').on('click', function () {
                clearTimeout(timeout);
                $toast.fadeOut(300, function() {
                    $(this).remove();
                });
            });
        };
    })(jQuery);

</script>

<script>
    $(document).ready(function () {
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                $.toast('error', {
                    message: @json($error),
                    duration: 4000,
                });
            @endforeach
        @endif

        @if (session('error'))
            $.toast('error', {
                message: @json(session('error')),
                duration: 4000,
            });
        @endif

        @if (session('success'))
            $.toast('success', {
                message: @json(session('success')),
                duration: 4000,
            });
        @endif
    });
</script>



</body>

</html>
