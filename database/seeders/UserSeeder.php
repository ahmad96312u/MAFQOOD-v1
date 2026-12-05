<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@mafqood.com'],
            [
                'name' => 'مستخدم تجريبي',
                'password' => Hash::make('admin1234'),
                'phone' => '+963999999999',
                'is_active' => true,
                'email_verified_at' => now(),
                // 'locale' => 'ar',
            ]
        );
    }
}
