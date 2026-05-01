<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@academie.com',
            'password' => bcrypt('admin1234'),
        ]);

        $admin->assignRole('admin');
    }
}