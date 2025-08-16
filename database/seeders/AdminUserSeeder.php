<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // return if admin email and password not configured
        if(!(env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')))
            return;
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL')], 
            [
                'name' => 'Super Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD')), 
                'is_admin' => true, 
                'notifications_enabled' => true,
                'phone' => null,
            ]
        );
    }
}
