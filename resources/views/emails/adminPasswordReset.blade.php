@extends('emails.layouts.app')
@section('content')
<div class="content" id="email-content">
                         
                            <h1>Hey!</h1>
                            <p style="color:#526780;">We have received a password reset request on this  {{$email}} email.</p>
                            <p style="text-align: center; width: 100%;"> 
                                        <a href="{{$link}}" class="button" target="_blank" rel="noopener">Password reset link</a>
                            </p>
                            <p style="color:#526780">Link will expire in next 60 min.</p>
                            <p style="color:#526780;">Best Regards,<br>Find.dk</p>
</div>
@endsection                  
