<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken($reservasi)
    {
        $params = [
            'transaction_details' => [
                'order_id' => $reservasi->kode_booking,
                'gross_amount' => (int) $reservasi->total_harga,
            ],
            'customer_details' => [
                'first_name' => $reservasi->user->name,
                'email' => $reservasi->user->email,
            ],
            'item_details' => [
                [
                    'id' => $reservasi->id_kamar,
                    'price' => (int) $reservasi->harga,
                    'quantity' => $reservasi->durasi,
                    'name' => $reservasi->kamar->nama_kamar . ' - ' . $reservasi->kamar->hotel->nama_hotel,
                ]
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function handleNotification()
    {
        $notification = new Notification();
        
        return [
            'order_id' => $notification->order_id,
            'status_code' => $notification->status_code,
            'transaction_status' => $notification->transaction_status,
            'fraud_status' => $notification->fraud_status ?? null,
        ];
    }
}