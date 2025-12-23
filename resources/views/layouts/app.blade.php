@php 
    $desc = $description ?? (generalSetting('websiteDescription'));
    $desc = str_replace(["\r", "\n"], ' ', $desc);
    // Truncate to, say, 100 characters
    $truncatedDesc = mb_strimwidth($desc, 0, 255, "...");
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">

    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> Book our service in just 1 minute</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link id="themeStylesheet" rel="stylesheet" href="{{ asset('css/light.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.5.2/cdn.js" defer></script>
    <style type="text/tailwindcss">
        @import url("https://fonts.googleapis.com/css2?family=Geologica:wght@100..900&display=swap");

        @layer utilities {
            *{
        box-sizing: border-box !important;
        font-family: Geologica, sans-serif !important;
            }
        }
        .fa-classic, .fa-light, .fa-regular, .fa-solid, .fa-thin, .fal, .far, .fas, .fat,.fa-brands {
        font-family: "Font Awesome 6 Pro" !important;
        }
        .heart-icon i ,.heart-icon2 i{
            transition: color 0.3s ease;
        }
        .heart-icon i.fa-solid,.heart-icon2 i.fa-solid  {
            color: red; /* Change color if needed */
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/js-cookie/dist/js.cookie.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('favicon-32x32.png')}}">
    <script src="https://kit.fontawesome.com/38b4fa35e3.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css'])
</head>


<body>
    <div class="container-fluid relative">
        <!-- main body content start -->
        @include('layouts.includes.header')
        <!-- main body content end -->
        <!-- main body content start -->
        <div class="min-h-[50vh]"> @yield('content')</div>
        <!-- main body content end -->
        <!-- required component -->
        <!-- footer start -->
        @include('layouts.includes.footer')
        <!-- footer end -->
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
        $(document).ready(function () {
            // Create tooltip container
            const tooltip = $('<div id="global-tooltip"></div>').appendTo('body').hide();
            // Show tooltip on hover
            $(document).on('mouseenter', '[title]', function () {
                const $this = $(this);
                const title = $this.attr('title');
                // Store title in data and clear the attribute to avoid default behavior
                $this.data('tooltip-title', title).removeAttr('title');
                // Show custom tooltip
                tooltip.text(title).fadeIn(200);
            });
            // Position tooltip with mouse movement
            $(document).on('mousemove', '[data-tooltip-title]', function (e) {
                tooltip.css({
                    top: e.pageY + 20,
                    left: e.pageX - 20,
                });
            });
            // Hide tooltip on mouse leave
            $(document).on('mouseleave', '[data-tooltip-title]', function () {
                const $this = $(this);
                $this.attr('title', $this.data('tooltip-title')); // Restore title attribute
                $this.removeData('tooltip-title'); // Remove stored title
                tooltip.hide();
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            let lang = "{{ app()->getLocale() }}"; // Get Laravel's current language
            // Dynamically load the validation language file
            let script = document.createElement('script');
            script.src = `https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_${lang}.min.js`;
            script.onload = function () {
                console.log(`Validation messages loaded for: ${lang}`);
            };
            script.onerror = function () {
                console.log(`No translation file found for: ${lang}, defaulting to English.`);
            };
            document.head.appendChild(script);
        });
    </script>
    <script>
        $(document).ready(function () {
            function loadTheme() {
                let theme = Cookies.get('theme') || 'light'; // Default to light mode
                let url = "{{ asset('css/:theme') }}".replace(':theme', theme);
                $('#themeStylesheet').attr('href', url + '.css');
                // Toggle icon and text
                updateThemeUI(theme);
            }
            function updateThemeUI(theme) {
                if (theme === 'dark') {
                    $('#themeIcon').removeClass('fa-moon').addClass('fa-sun'); // Change to sun icon
                    $('#themeText').text('{{__("light")}}'); // Change text to "Light"

                } else {
                    $('#themeIcon').removeClass('fa-sun').addClass('fa-moon'); // Change to moon icon
                    $('#themeText').text('{{__("dark")}}'); // Change text to "Dark"
                }
            }
            // Apply saved theme on page load
            // loadTheme();
            // Toggle theme on button click
            $('.toggleTheme').on('click', function () {
                let currentTheme = Cookies.get('theme') || 'light';
                let newTheme = currentTheme === 'light' ? 'dark' : 'light';
                let url = "{{ asset('css/:theme') }}".replace(':theme', newTheme);
                $('#themeStylesheet').attr('href', url + '.css');
                Cookies.set('theme', newTheme, { expires: 7 });
                // Update UI elements
                //  updateThemeUI(newTheme);
                if (newTheme === 'dark') {
                    $('.themeIcon').removeClass('fa-moon').addClass('fa-sun'); // Change to sun icon
                    $('.themeText').text('{{__("light")}}'); // Change text to "Light"

                    $('.light-mode').removeClass('hidden').addClass('md:flex');
                    $('.dark-mode').removeClass('md:flex').addClass('hidden');
                } else {
                    $('.themeIcon').removeClass('fa-sun').addClass('fa-moon'); // Change to moon icon
                    $('.themeText').text('{{__("dark")}}'); // Change text to "Dark"

                    $('.dark-mode').removeClass('hidden').addClass('md:flex');
                    $('.light-mode').removeClass('md:flex').addClass('hidden');

                }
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
                else {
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

    @stack('js')
</body>

</html>