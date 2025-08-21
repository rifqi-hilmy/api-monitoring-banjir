<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@email.test',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'roles' => 'admin',
            'phone' => '081234567890',
            'address' => 'Alamat Admin',
        ]);

        User::create([
            'name' => 'Petugas User',
            'email' => 'petugas@email.test',
            'username' => 'petugas',
            'password' => bcrypt('password'),
            'roles' => 'petugas',
            'phone' => '081234567891',
            'address' => 'Alamat Petugas',
        ]);

        User::create([
            'name' => 'Warga User',
            'email' => 'warga@email.test',
            'username' => 'warga',
            'password' => bcrypt('password'),
            'roles' => 'warga',
            'phone' => '081324503367',
            'address' => 'Alamat Warga',
        ]);
    }
}
