<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@cahayafitrimandiri.co.id',
            'password' => Hash::make('admin123'),
            'nohp' => '081234567890',
            'alamat' => 'Kantor PT Cahaya Fitri Mandiri Energi',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pelanggan Contoh',
            'username' => 'customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('customer123'),
            'nohp' => '081234567891',
            'alamat' => 'Jl. Contoh No. 1',
            'role' => 'customer',
        ]);

        $layanans = [
            [
                'nama_layanan' => 'Instalasi Listrik Rumah & Gedung',
                'deskripsi' => 'Pemasangan instalasi listrik baru untuk rumah tinggal, ruko, hingga gedung bertingkat sesuai standar PUIL.',
                'harga_mulai' => 2500000,
            ],
            [
                'nama_layanan' => 'Perawatan & Perbaikan Panel Listrik',
                'deskripsi' => 'Pemeriksaan, perawatan berkala, dan perbaikan panel listrik (MDP/SDP) untuk menjaga keandalan sistem kelistrikan.',
                'harga_mulai' => 1500000,
            ],
            [
                'nama_layanan' => 'Supplier Material & Komponen Kelistrikan',
                'deskripsi' => 'Penyediaan kabel, MCB, panel, lampu, dan komponen kelistrikan lainnya dengan kualitas terjamin.',
                'harga_mulai' => 500000,
            ],
            [
                'nama_layanan' => 'Instalasi Genset & Panel ATS/AMF',
                'deskripsi' => 'Pemasangan genset beserta panel ATS/AMF untuk kebutuhan sumber daya cadangan bangunan.',
                'harga_mulai' => 5000000,
            ],
            [
                'nama_layanan' => 'Pemasangan Penangkal Petir',
                'deskripsi' => 'Perencanaan dan instalasi sistem penangkal petir untuk melindungi bangunan dari sambaran petir.',
                'harga_mulai' => 3000000,
            ],
        ];

        foreach ($layanans as $layanan) {
            Layanan::create($layanan);
        }
    }
}
