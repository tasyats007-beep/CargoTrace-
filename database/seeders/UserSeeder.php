<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $isProduction = app()->environment('production');

        $adminPass = env('SEED_ADMIN_PASSWORD', $isProduction ? '' : 'password');
        $operatorPass = env('SEED_OPERATOR_PASSWORD', $isProduction ? '' : 'password');
        $customerPass = env('SEED_CUSTOMER_PASSWORD', $isProduction ? '' : 'password');

        if ($isProduction) {
            foreach (['SEED_ADMIN_PASSWORD' => $adminPass, 'SEED_OPERATOR_PASSWORD' => $operatorPass, 'SEED_CUSTOMER_PASSWORD' => $customerPass] as $key => $val) {
                if (empty($val) || $val === 'password' || strlen($val) < 10) {
                    throw new \RuntimeException("{$key} must be set to a strong password (min 10 chars, not 'password') in production.");
                }
            }
        }

        $users = [
            [
                'name' => 'Alya Pratama (Admin)',
                'email' => env('SEED_ADMIN_EMAIL', 'admin@cargotrace.test'),
                'password' => Hash::make($adminPass),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Bima Wijaya (Operator)',
                'email' => env('SEED_OPERATOR_EMAIL', 'operator@cargotrace.test'),
                'password' => Hash::make($operatorPass),
                'role' => User::ROLE_OPERATOR,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'PT Nusantara Export',
                'email' => env('SEED_CUSTOMER_EMAIL', 'customer@cargotrace.test'),
                'password' => Hash::make($customerPass),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'EuroTrade Imports BV',
                'email' => env('SEED_CUSTOMER2_EMAIL', 'customer2@cargotrace.test'),
                'password' => Hash::make($customerPass),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
