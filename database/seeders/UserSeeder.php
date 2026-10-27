<?php

namespace Database\Seeders;

use App\Core\Constants\AuthConstants;
use App\Core\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superUser = User::create([
            'account' => env('SUPERUSER_ACCOUNT', 'superuser'),
            'email' => env('SUPERUSER_EMAIL', 'superuser@example.com'),
            'password' => env('SUPERUSER_PASSWORD', 'password')
        ]);

        $superUser->assignRole(AuthConstants::CAN_SUPERADMIN);
    }
}
