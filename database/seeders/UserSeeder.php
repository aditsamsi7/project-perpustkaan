<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::updateOrCreate(
            ['email' => 'admin@pens.ac.id'],
            [
                'name' => 'Bambang Sutrisno',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // PETUGAS
        User::updateOrCreate(
            ['email' => 'petugas1@pens.ac.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas2@pens.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        // USER / MAHASISWA
        $users = [
            ['name' => 'Aditya Saputra', 'email' => 'aditya@pens.ac.id'],
            ['name' => 'Dinda Ayu Maharani', 'email' => 'dinda@pens.ac.id'],
            ['name' => 'Muhammad Rizky Pratama', 'email' => 'rizky@pens.ac.id'],
            ['name' => 'Nabila Putri Ramadhani', 'email' => 'nabila@pens.ac.id'],
            ['name' => 'Fajar Maulana', 'email' => 'fajar@pens.ac.id'],
            ['name' => 'Rania Safitri', 'email' => 'rania@pens.ac.id'],
            ['name' => 'Bagas Dwi Saputra', 'email' => 'bagas@pens.ac.id'],
            ['name' => 'Salsabila Nur Aini', 'email' => 'salsabila@pens.ac.id'],
            ['name' => 'Rafi Ahmad Fauzan', 'email' => 'rafi@pens.ac.id'],
            ['name' => 'Citra Lestari', 'email' => 'citra@pens.ac.id'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                ]
            );
        }
    }
}
