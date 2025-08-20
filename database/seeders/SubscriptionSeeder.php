<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\SubscriptionTranslation;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $subscriptions = [
            [
                'subscription_id' => 1,
                'code' => 'silver',
                'name_ar' => 'الإشتراك الفضي',
                'name_en' => 'Silver',
            ],
            [
                'subscription_id' => 2,
                'code' => 'diamond',
                'name_ar' => 'الإشتراك الماسي',
                'name_en' => 'Diamond',
            ],
            [
                'subscription_id' => 3,
                'code' => 'gold',
                'name_ar' => 'الإشتراك الذهبي',
                'name_en' => 'Gold',
            ],
        ];

        foreach ($subscriptions as $subscription) {
            $this->seedSubscription($subscription);
        }
    }

    public static function seedSubscription($subscription) 
    {
        $new_subscription = Subscription::create([
            'code' => $subscription['code'],
            'status' => true,
        ]);
        foreach (['ar','en'] as $key) {
            SubscriptionTranslation::create([
                'subscription_id' => $new_subscription->id,
                'name' => $subscription['name_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
