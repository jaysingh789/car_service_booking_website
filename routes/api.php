<?php


use Illuminate\Http\Request;
use Stripe\Webhook;

Route::post('/stripe/webhook', function (Request $request) {
    $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

    $payload = $request->getContent();
    $sig_header = $request->header('Stripe-Signature');

    try {
        $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
    } catch(\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 400);
    }

    if ($event->type === 'checkout.session.completed') {
        $session = $event->data->object;
        $orderId = $session->metadata->order_id;
        // ✅ Mark order as paid in your database here
    }

    return response()->json(['status' => 'success']);
});


?>