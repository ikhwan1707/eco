<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('waste_types')->insert([
            ['name' => 'Plastik', 'co2_factor' => 2.0, 'reward_per_kg' => 200, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kertas', 'co2_factor' => 1.0, 'reward_per_kg' => 150, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Organik', 'co2_factor' => 0.5, 'reward_per_kg' => 50, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kaca', 'co2_factor' => 0.8, 'reward_per_kg' => 100, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Logam', 'co2_factor' => 3.0, 'reward_per_kg' => 500, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        DB::table('users')->insert([
            [
                'name' => 'Zahra Keisha',
                'email' => 'zahra@ecocycle.id',
                'password' => Hash::make('123456789'),
                'role' => 'warga',
                'address' => 'Jl. Mawar No. 10, RT 02 RW 05',
                'phone' => '081234567890',
                'rw_name' => 'RW 05',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@banksampah.id',
                'password' => Hash::make('password'),
                'role' => 'mitra',
                'address' => 'Jl. Flamboyan No. 5',
                'phone' => '081298765432',
                'rw_name' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin EcoCycle',
                'email' => 'admin@ecocycle.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'address' => 'Kantor Pusat',
                'phone' => '085712345678',
                'rw_name' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Joko Warga',
                'email' => 'joko@ecocycle.id',
                'password' => Hash::make('password'),
                'role' => 'warga',
                'address' => 'Jl. Kenanga No. 12, RT 03 RW 05',
                'phone' => '081234567891',
                'rw_name' => 'RW 05',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        
        DB::table('banks')->insert([
            [
                'name' => 'Bank Sampah Maju Jaya',
                'address' => 'Jl. Kenanga No. 12, RT 03 RW 05, Kelurahan Merdeka',
                'latitude' => -6.200000,
                'longitude' => 106.816666,
                'operation_hours' => 'Senin - Sabtu, 08:00 - 16:00 WIB',
                'contact' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bank Sampah Berseri',
                'address' => 'Jl. Melati No. 7, RT 01 RW 03, Kelurahan Harapan',
                'latitude' => -6.210000,
                'longitude' => 106.820000,
                'operation_hours' => 'Senin - Jumat, 09:00 - 15:00 WIB',
                'contact' => '081234567891',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TPS3R RW 08',
                'address' => 'Jl. Anggrek No. 22, RT 04 RW 08, Kelurahan Mandiri',
                'latitude' => -6.195000,
                'longitude' => 106.810000,
                'operation_hours' => 'Senin - Sabtu, 07:00 - 14:00 WIB',
                'contact' => '081234567892',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bank Sampah Hijau Lestari',
                'address' => 'Jl. Flamboyan No. 5, RT 02 RW 02',
                'latitude' => -6.205000,
                'longitude' => 106.825000,
                'operation_hours' => 'Senin - Sabtu, 08:30 - 15:30 WIB',
                'contact' => '081234567893',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}