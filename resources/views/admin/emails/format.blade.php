<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Email')</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            overflow: hidden;
        }
        .header {
            background-color: #f4f4f4;
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }
        .header a {
            text-decoration: none;
            color: #ffffff;
        }
        .header a:hover {
            text-decoration: underline;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .header span {
            color: #ffffff;
            font-size: 20px;
        }
        .content {
            padding: 20px;
            color: #333333;
            font-size: 16px;
            line-height: 1.6;
        }
        .footer {
            background-color: #f4f4f4;
            color: #888888;
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }
        .footer a {
            color: #3e7194;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <a href="http://127.0.0.1:8001" class="flex items-center justify-center">
                <h1 style="color:black;">Find<span style="color: #3e7194;">.dk</span></h1>
            </a>
        </div>

        <!-- Body Content -->
        <div class="content" id="email-content">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} <a href="http://127.0.0.1:8001">Find.dk</a>. All rights reserved.</p>
            <p>
                <a href="{{ url('/') }}">Visit our website</a> | 
                <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
            </p>
        </div>
    </div>
</body>
</html>