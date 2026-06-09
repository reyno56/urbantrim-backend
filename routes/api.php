<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get(
    '/auth/google',
    [AuthController::class, 'redirectToGoogle']
);

Route::get(
    '/auth/google/callback',
    [AuthController::class, 'handleGoogleCallback']
);

/*
|--------------------------------------------------------------------------
| Booking
|--------------------------------------------------------------------------
*/

Route::get(
    '/bookings',
    [BookingController::class, 'index']
);

Route::post(
    '/bookings',
    [BookingController::class, 'store']
);

Route::put(
    '/bookings/{id}/status',
    [BookingController::class, 'updateStatus']
);

/*
|--------------------------------------------------------------------------
| Payment
|--------------------------------------------------------------------------
*/

Route::post(
    '/payment/generate',
    [PaymentController::class, 'generateQR']
);

/*
|--------------------------------------------------------------------------
| Test Onopay
|--------------------------------------------------------------------------
*/

Route::get('/payment-test', function () {

    $response = Http::asForm()->post(
        'http://onopay.web.id/api/v1/payment/qr/generate',
        [
            'phone_number' => '083163195605',
            'amount' => 50000,
            'merchant_code' => 'UrbanTrim',
            'description' => 'Booking UrbanTrim',
            'qr_mode' => 'single_use'
        ]
    );

    return response()->json(
        $response->json()
    );
});