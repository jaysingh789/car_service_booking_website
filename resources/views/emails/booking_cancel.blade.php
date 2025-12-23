@extends('emails.layouts.app')

@section('content')

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin:auto; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background:#ffffff; padding: 0;">
    <tr>
        <td style="padding-top: 25px;">

            <h2 style="
                margin: 0 0 15px 0;
                font-size: 22px;
                font-weight: 700;
                color: #222;">
                Booking Cancelled
            </h2>

            <p style="font-size: 16px; color: #444;">
                Hello {{ $customer_name }},
            </p>

            <p style="font-size: 15px; line-height: 1.6; color: #555;">
                Your booking has been cancelled.
            </p>

            <!-- Booking Details Card -->
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" 
                   style="background:#f7f9fc; border-radius: 10px; padding: 18px; margin: 15px 0;">
                <tr><td style="font-size: 15px; color: #333; line-height: 1.6;">

                    <strong>Booking ID:</strong> {{ $booking_id }} <br>
                    <strong>Car:</strong> {{ $car_model }} <br>
                    <strong>Service:</strong> {{ $service_name }} <br>
                    <strong>Date & Time:</strong> {{ $date_time }} <br>
                </td></tr>
            </table>

            <p style="font-size: 15px; color: #444; margin-bottom: 10px;">
               If this cancellation was a mistake, you can make a new booking anytime at sgkeeper.com.
            </p>

   

        </td>
    </tr>
</table>

@endsection
