<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function generateQR(Request $request)
    {
        $response = Http::asForm()->post(
    'http://onopay.web.id/api/v1/payment/qr/generate',
    [
        'phone_number' => '083163195605',
        'amount' => 50000,
        'merchant_code' => 'urbantrim',
        'description' => 'Booking UrbanTrim',
        'qr_mode' => 'single_use'
    ]
);

        return response()->json(
            $response->json()
        );
    }
}