<nav class="bg-color-primary border-[var(--fourth-color)] d:bg-gray-900 sticky top-0 z-50">
    <div class="navbar-div max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <div class="flex items-center justify-between   w-full gap-4 ">
            <div class="logo-container min-w-[45px] min-h-[45px]">
                <div class="flex">
                    @include('components.logo')
                </div>
            </div>
            <div class="flex">
                 
                   <a href="https://sgkeeper.com/" class="bg-blue-500 text-white px-4 py-2 rounded md:text-base text-xs">Home  </a>

                   @auth('admin')
                      <a href="{{ route('admin.dashboard') }}" class="ml-2 bg-green-500 text-white px-4 py-2 rounded md:text-base text-xs">Admin Dashboard</a>
                   @endauth
            </div>
        </div>

    </div>
</nav>

<script>
    $('#menu-button').click(function () {
        $('#navbar-default').toggleClass('hidden block')
    })
</script>


<style>
    html {
  scroll-behavior: smooth;
}
</style>
<script>
  $(document).ready(function () {
    $('#menuToggle').click(function () {
      $('#mobileMenu').slideToggle();
    }); 

    $('a[href^="#"]').on('click', function (e) {
      e.preventDefault();

      var target = $($(this).attr('href'));
      if (target.length) {
        $('html, body').animate({
          scrollTop: target.offset().top
        }, 300); // 600ms animation
      }

      // Optional: Close the mobile menu after click
      if ($(window).width() < 768) {
        $('#mobileMenu').slideUp();
      }
    });
  });

  
</script>
