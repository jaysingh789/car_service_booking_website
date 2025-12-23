@extends('emails.layouts.app')
@section('content')
<div class="content" id="email-content"> 
                         
                            <h1>Hej!</h1>
                            <p style="color:#526780;">   Du modtager denne e-mail, fordi vi har modtaget en anmodning om at ændre e-mailadressen for din konto.</p>
                            <p style="text-align: center; width: 100%;"> 
                                        <a href="{{$verificationUrl}}" class="button" target="_blank" rel="noopener">  Bekræft e-mail</a>
                            </p>
                            <p style="color:#526780"> Dette bekræftelseslink udløber om 60 minutter.</p>

                            <p style="color:#526780"> Hvis du ikke har anmodet om at ændre e-mail, kræves der ingen yderligere handling..</p>

                            <p style="color:#526780;">Med venlig hilsen,<br>Find.dk</p>

                            <p style="width:100%; word-wrap: break-word; white-space: normal; color:#526780;margin-top:30px !important;">
                                
                                Hvis du har problemer med at klikke på 'bekræft e-mail'-knappen, kan du kopiere og indsætte URL'en nedenfor i din webbrowser: 
                                <a href="{{$verificationUrl}}" style="word-wrap: break-word; white-space: normal;">{{$verificationUrl}}</a>
                              </p>
                              
</div>
                          
                       
@endsection



