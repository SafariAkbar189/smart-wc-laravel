<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    \App\Models\User::create([
        'name' => 'Admin WC',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('admin@1234'), // Passwordnya: admin@1234
    ]);
    }
}
