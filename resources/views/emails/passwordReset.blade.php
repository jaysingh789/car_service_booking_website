@extends('emails.layouts.app')
@section('content')
<div class="content" id="email-content">
  <p style="color:#333333;">Hej</p>
  <p style="color:#333333;">Du modtager denne e-mail, fordi vi har modtaget en anmodning om nulstilling af adgangskoden til din konto.</p>
  <p style="left-margin:50px;"> 
    &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{$url}}" class="button" target="_blank" rel="noopener">Nulstil adgangskode - Klik her</a>
  </p>
  <p style="color:#333333;">Link udløber om 60 minutter.</p>
  <p style="color:#333333;">Kontakt support, hvis det ikke er dig selv der har bedt om nulstilling af dit password.</p>
  <p style="color:#333333;">Med venlig hilsen,<br>{{ generalSetting('websiteName') }}</p>
  <p style="font-size: 11px; width:100%; word-wrap: break-word; white-space: normal; color:#999999; margin-top:30px !important;">
    Hvis du har problemer med at klikke på knappen, kan du kopiere og indsætte URL'en nedenfor i din webbrowser:
      <a href="{{$url}}" style="word-wrap: break-word; white-space: normal;">{{$url}}</a>
  </p>
</div>
@endsection