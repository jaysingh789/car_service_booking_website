<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsappApiController extends Controller
{
    


public function sendWhatsAppConfirmation($booking)
{
    // TEMPLATE VARIABLES
    $customerName = $booking->full_name;                 // John
    $carModel     = $booking->car_maker . ' ' . $booking->car_model; // BMW X5
    $serviceName  = $booking->services;                  // Ceramic Coating
    $timeSlot     = $booking->booking_day . ' ' . $booking->booking_time;              // 10:30 to 11:00

    // BUTTON URLS
    // $rescheduleLink = route('booking.reschedule', $booking->id);
    // $cancelLink     = route('booking.cancel', $booking->id);

    $rescheduleLink =  $booking->id;
    $cancelLink     =  $booking->id;

    // RECEIVER NUMBER (WITHOUT +)
      $waNumber = $booking->phone ?? '919131730983';
    // $waNumber = '919131730983';

    // META CREDENTIALS
    $token         = env('WHATSAPP_TOKEN');
    $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');

    // META GRAPH API URL (v19.0)
    $url = "https://graph.facebook.com/v19.0/{$phoneNumberId}/messages";

    // PAYLOAD (MATCHING CURL)
    $payload = [
        "messaging_product" => "whatsapp",
        "to" => $waNumber,
        "type" => "template",
        "template" => [
            "name" => "keeper_booking_confirmation",
            "language" => [
                "code" => "en"
            ],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => [
                        ["type" => "text", "text" => $customerName],
                        ["type" => "text", "text" => $carModel],
                        ["type" => "text", "text" => $serviceName],
                        ["type" => "text", "text" => $timeSlot],
                    ]
                ],
                [
                    "type" => "button",
                    "sub_type" => "url",
                    "index" => "0",
                    "parameters" => [
                        ["type" => "text",
                         "text" => (string) $rescheduleLink]
                    ]
                ],
                [
                    "type" => "button",
                    "sub_type" => "url",
                    "index" => "1",
                    "parameters" => [
                        ["type" => "text", 
                        "text" => (string) $cancelLink]
                    ]
                ]
            ]
        ]
    ];

    // SEND REQUEST
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$token}",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // LOG RESPONSE (recommended)
    \Log::info('WhatsApp API Response', [
        'status' => $httpCode,
        'response' => $response
    ]);

    return $response;
}

public function sendWhatsAppReschedule($booking)
{
    // TEMPLATE VARIABLES
    $customerName = $booking->full_name;                 // John
    $carModel     = $booking->car_maker . ' ' . $booking->car_model; // BMW X5
    $serviceName  = $booking->services;                  // Ceramic Coating
    $timeSlot     = $booking->booking_day . ' ' . $booking->booking_time;              // 10:30 to 11:00

    // BUTTON URLS
    // $rescheduleLink = route('booking.reschedule', $booking->id);
    // $cancelLink     = route('booking.cancel', $booking->id);

    $rescheduleLink =  $booking->id;
    $cancelLink     =  $booking->id;

    // RECEIVER NUMBER (WITHOUT +)
     $waNumber = $booking->phone ?? '919131730983';
    // $waNumber = '919131730983';

    // META CREDENTIALS
    $token         = env('WHATSAPP_TOKEN');
    $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');

    // META GRAPH API URL (v19.0)
    $url = "https://graph.facebook.com/v19.0/{$phoneNumberId}/messages";

    // PAYLOAD (MATCHING CURL)
    $payload = [
        "messaging_product" => "whatsapp",
        "to" => $waNumber,
        "type" => "template",
        "template" => [
            "name" => "booking_updated",
            "language" => [
                "code" => "en"
            ],
            "components" => [
                [
                    "type" => "body",
                    "parameters" => [
                        ["type" => "text", "text" => $customerName],
                        ["type" => "text", "text" => $carModel],
                        ["type" => "text", "text" => $serviceName],
                        ["type" => "text", "text" => $timeSlot],
                    ]
                ],
                [
                    "type" => "button",
                    "sub_type" => "url",
                    "index" => "0",
                    "parameters" => [
                        ["type" => "text",
                         "text" => (string) $rescheduleLink]
                    ]
                ],
                [
                    "type" => "button",
                    "sub_type" => "url",
                    "index" => "1",
                    "parameters" => [
                        ["type" => "text", 
                        "text" => (string) $cancelLink]
                    ]
                ]
            ]
        ]
    ];

    // SEND REQUEST
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer {$token}",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // LOG RESPONSE (recommended)
    \Log::info('WhatsApp API Response', [
        'status' => $httpCode,
        'response' => $response
    ]);

    return $response;
}

}
