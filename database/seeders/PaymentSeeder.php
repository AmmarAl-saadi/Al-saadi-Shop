<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            [
                'paypal' => 1,
                'paypal_key' => env('PAYPAL_CLIENT_ID', 'your_paypal_client_id'),
                'paypal_secret' => env('PAYPAL_SECRET', 'your_paypal_secret'),
                'cash_on_delivery' => 1,

                'razorpay_key' => env('RAZORPAY_KEY', 'your_razorpay_key'),
                'razorpay_secret' => env('RAZORPAY_SECRET', 'your_razorpay_secret'),
                'stripe_key' => env('STRIPE_KEY', 'your_stripe_publishable_key'),
                'stripe_secret' => env('STRIPE_SECRET', 'your_stripe_secret_key'),
                'admin_id' => 1,

                'razorpay' => 1,
                'stripe' => 1,
                'flutterwave' => 1,
                'fw_environment' => env('FLW_ENVIRONMENT', 'development'),
                'fw_public_key' => env('FLW_PUBLIC_KEY', 'your_flutterwave_public_key'),
                'fw_secret_key' => env('FLW_SECRET_KEY', 'your_flutterwave_secret_key'),
                'fw_encryption_key' => env('FLW_ENCRYPTION_KEY', 'your_flutterwave_encryption_key'),
            ]
        ];


        $admin = Admin::where('id', 1)->first();

        if(!Payment::first() && $admin){
            foreach ($items as $i) {
                Payment::create($i);
            }
        }


    }
}
