<?php

namespace Database\Seeders;

use App\Models\PaymentWay;
use App\Models\PaymentWayTranslation;
  use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PaymentWaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payment_ways = [
            [
                'id' => 1,
                'payment_way_id' => 1,
                'status' => 1,
                'name_ar' => 'تحويل بنكي',
                'name_en' => 'Bank Transfer',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
            ],
            [
                'id' => 2,
                'payment_way_id' => 2,
                'status' => 1,
                'name_ar' => 'عملات رقمية',
                'name_en' => 'Bitcoin',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
            ],
        ];

        foreach ($payment_ways as $payment_way) {
            $this->seedPaymentWay($payment_way);
        }
    }

    public static function seedPaymentWay($payment_way) 
    {
        foreach (['ar','en'] as $key) {
            $new_payment_way = PaymentWay::firstOrCreate([
                'id' => $payment_way['id'],
                'status' => $payment_way['status']
            ]);
            PaymentWayTranslation::firstOrCreate([
                'payment_way_id' => $new_payment_way->id,
                'name' => $payment_way['name_' . $key],
                'description' => $payment_way['description_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
