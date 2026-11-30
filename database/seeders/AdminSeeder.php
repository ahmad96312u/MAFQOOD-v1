<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        Admin::firstOrCreate(['email' => 'ammar@gmail.com'], [
            'name' => 'Admin',
            'password' => Hash::make('123456789'),
            'super_admin' => true, // 1 // 0
        ]);
        Admin::firstOrCreate(['email' => 'khaledalahmad171@gmail.com'], [
            'name' => 'Ahmad Admin',
            'password' => Hash::make('123456789'),
            'super_admin' => true, // 1 // 0
        ]);

    }
}
