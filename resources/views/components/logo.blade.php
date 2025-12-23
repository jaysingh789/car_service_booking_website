@if(generalSetting('websiteTheme') == 3)
@if(isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'dark')
        <a href="/" class="flex items-center justify-start"><img class="logo-image" src="/logo-dark.png" style="height:34px;"></a>
@else
        <a href="/" class="flex items-center justify-start"><img class="logo-image" src="/logo-light.png" style="height:34px;"></a>
@endif

@elseif(generalSetting('websiteTheme') == 2) 
    <a href="/" class="flex items-center justify-start"><img class="logo-image" src="/logo-dark.png" style="height:34px;"></a>
@elseif(generalSetting('websiteTheme') == 1) 
    <a href="/" class="flex items-center justify-start"><img class="logo-image" src="/logo-light.png" style="height:34px;"></a>
@else
    <a href="/" class="flex items-center justify-start"><img class="logo-image" src="/logo-light.png" style="height:34px;"></a>
@endif