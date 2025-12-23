<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'KeePer LABO' }}</title>
</head>

<body style="font-family: Arial, sans-serif; background: #ffffff; padding: 25px; color:#000;">

    <div style="max-width: 650px; margin: 0 auto;">

        {{-- MAIN CONTENT --}}
        @yield('content')

        <br><br>

        {{-- FOOTER --}}
        <p style="color:#333; font-size:14px; line-height: 22px;">
            For assistance, contact us at 
            <a href="mailto:info@sgkeeper.com">info@sgkeeper.com</a> 
            or +65 8889 2850.
        </p>

        <p style="font-size:14px; color:#333;">
            Thank you for choosing KeePer LABO.
        </p>

        <br>

        <p style="font-weight: bold; font-size: 15px;">KeePer LABO Singapore <br>
        10 Ubi View, #1F, Autobacs 408543</p>

        <a href="https://sgkeeper.com">sgkeeper.com</a>

        <br><br>

        {{-- LOGOS --}}
        <img src="https://booking.sgkeeper.com/logo.png" style="height:55px; margin-right:15px;">

        <br><br>

        <p style="color:#e74c3c; font-size: 13px;">
            This is an automatically generated message. Please do not reply to this email, 
            as responses to this address will not be monitored.
        </p>

    </div>
</body>
</html>
