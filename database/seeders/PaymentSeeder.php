<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            [
                'name' => 'Bank BCA',
                'logo' => 'payments/bca.png',
                'no' => '7880635037'
            ],
            [
                'name' => 'Bank BNI',
                'logo' => 'payments/bni.png',
                'no' => ' 0265239763'
            ],
            [
                'name' => 'Bank Mandiri',
                'logo' => 'payments/mandiri.png',
                'no' => '9000007510994'
            ],
            [
                'name' => 'BRI',
                'logo' => 'payments/bri.png',
                'no' => '115501003841508'
            ],
            [
                'name' => 'QRIS',
                'logo' => 'payments/qris.png',
                'no' => null
            ],
        ];

        foreach ($payments as $payment) {
            Payment::updateOrCreate(
                ['name' => $payment['name']], // unique identifier
                $payment
            );
        }
    }
}
