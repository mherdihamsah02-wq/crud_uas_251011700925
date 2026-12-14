<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => config('kurasi.admin_username')],
            ['name' => config('kurasi.admin_name'), 'password' => config('kurasi.admin_password')]
        );
    }
}
