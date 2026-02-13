<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Medicine;
use App\Models\MedicineBatch;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        /*
        |--------------------------------------------------------------------------
        | 1️⃣ إنشاء 10 صيادلة بمدن مختلفة
        |--------------------------------------------------------------------------
        */

        $cities = [
            'Damascus',
            'Aleppo',
            'Homs',
            'Hama',
            'Latakia',
            'Tartus',
            'Daraa',
            'Deir ez-Zor',
            'Raqqa',
            'Idlib'
        ];

        foreach ($cities as $index => $city) {

            User::create([
                'name'      => 'Pharmacy ' . ($index + 1),
                'email'     => 'pharmacy' . ($index + 1) . '@test.com',
                'phone'     => '09999999' . $index,
                'password'  => Hash::make('123456'),
                'role'      => 'pharmacy',
                'city'      => $city,
                'is_active' => true,
                'email_verified_at'  => now()
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ إنشاء مستودع واحد
        |--------------------------------------------------------------------------
        */

        $warehouseUser = User::create([
            'name'      => 'Main Warehouse',
            'email'     => 'warehouse@test.com',
            'phone'     => '0988888888',
            'password'  => Hash::make('123456'),
            'role'      => 'warehouse',
            'city'      => 'Damascus',
            'is_active' => true,
             'email_verified_at'  => now()
        ]);

        $warehouse = Warehouse::create([
            'user_id'       => $warehouseUser->id,
            'worktime_from' => '08:00:00',
            'worktime_to'   => '18:00:00',
            'workdayes'     => 'Sunday-Thursday',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ إنشاء 10 أدوية لكل مستودع
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i <= 10; $i++) {

            $medicine = Medicine::create([
                'warehouse_id'  => $warehouse->id,
                'name'          => 'Medicine ' . $i,
                'classification'=> 'General',
                'manufacturer'  => 'Pharma Company ' . $i,
                'description'   => 'Test description for medicine ' . $i,
            ]);

            /*
            |--------------------------------------------------------------------------
            | إضافة تشغيلتين لكل دواء
            |--------------------------------------------------------------------------
            */

            for ($b = 1; $b <= 2; $b++) {

                MedicineBatch::create([
                    'medicine_id' => $medicine->id,
                    'batch_number'=> 'BATCH-' . $i . '-' . $b,
                    'expiry_date' => now()->addMonths(rand(6, 24)),
                    'price'       => rand(10, 100),
                    'quantity'    => rand(50, 200),
                    'minimum_order_quantity' => 5,
                ]);
            }
        }
    }
}

