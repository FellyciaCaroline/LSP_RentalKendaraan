<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\BankAccount;
use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        City::factory()->create([
            'city_name' => 'Palembang',
        ]);

        City::factory()->create([
            'city_name' => 'Jakarta',
        ]);

        City::factory()->create([
            'city_name' => 'Bandung',
        ]);

        City::factory()->create([
            'city_name' => 'Surabaya',
        ]);

        City::factory()->create([
            'city_name' => 'Yogyakarta',
        ]);

        BankAccount::factory()->create([
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder_name' => 'Rental Kendaraan',
            'is_active' => true,
        ]);

        BankAccount::factory()->create([
            'bank_name' => 'BRI',
            'account_number' => '9876543210',
            'account_holder_name' => 'Rental Kendaraan',
            'is_active' => true,
        ]);

        Announcement::factory()->create([
            'title' => 'Promo Juli',
            'content' => 'Diskon 20% untuk penyewaan kendaraan minimal 3 hari.',
        ]);

        Announcement::factory()->create([
            'title' => 'Jam Operasional',
            'content' => 'Rental buka setiap hari pukul 08.00 - 21.00 WIB.',
        ]);
    }
}
