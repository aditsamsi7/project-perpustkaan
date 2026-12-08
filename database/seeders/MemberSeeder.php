<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'nama' => 'Aditya Saputra',
                'nim' => '3124600001',
                'email' => 'aditya@pens.ac.id',
                'nomor_telepon' => '081234567801',
                'alamat' => 'Surabaya',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Dinda Ayu Maharani',
                'nim' => '3124600002',
                'email' => 'dinda@pens.ac.id',
                'nomor_telepon' => '081234567802',
                'alamat' => 'Sidoarjo',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Muhammad Rizky Pratama',
                'nim' => '3124600003',
                'email' => 'rizky@pens.ac.id',
                'nomor_telepon' => '081234567803',
                'alamat' => 'Gresik',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Nabila Putri Ramadhani',
                'nim' => '3124600004',
                'email' => 'nabila@pens.ac.id',
                'nomor_telepon' => '081234567804',
                'alamat' => 'Mojokerto',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Fajar Maulana',
                'nim' => '3124600005',
                'email' => 'fajar@pens.ac.id',
                'nomor_telepon' => '081234567805',
                'alamat' => 'Lamongan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Rania Safitri',
                'nim' => '3124600006',
                'email' => 'rania@pens.ac.id',
                'nomor_telepon' => '081234567806',
                'alamat' => 'Pasuruan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Bagas Dwi Saputra',
                'nim' => '3124600007',
                'email' => 'bagas@pens.ac.id',
                'nomor_telepon' => '081234567807',
                'alamat' => 'Bangkalan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Salsabila Nur Aini',
                'nim' => '3124600008',
                'email' => 'salsabila@pens.ac.id',
                'nomor_telepon' => '081234567808',
                'alamat' => 'Malang',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Rafi Ahmad Fauzan',
                'nim' => '3124600009',
                'email' => 'rafi@pens.ac.id',
                'nomor_telepon' => '081234567809',
                'alamat' => 'Bojonegoro',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Citra Lestari',
                'nim' => '3124600010',
                'email' => 'citra@pens.ac.id',
                'nomor_telepon' => '081234567810',
                'alamat' => 'Jombang',
                'status' => 'aktif',
            ],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['nim' => $member['nim']],
                $member
            );
        }
    }
}
