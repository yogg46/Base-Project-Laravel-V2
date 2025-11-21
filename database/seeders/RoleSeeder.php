<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Services\RoleModels;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoleModels::create(['role' => 'Super Admin', 'deskripsi' => 'User Super Admin']);
        RoleModels::create(['role' => 'Admin', 'deskripsi' => 'User Admin']);
        RoleModels::create(['role' => 'User Internal', 'deskripsi' => 'User Internal Terverifikasi']);
        RoleModels::create(['role' => 'User Registrasi Umum', 'deskripsi' => 'User Registrasi Umum']);
        RoleModels::create(['role' => 'User Umum', 'deskripsi' => 'User Umum Terverifikasi']);
        RoleModels::create(['role' => 'No Akses', 'deskripsi' => 'User Belum Setting Hak Akses']);
        RoleModels::create(['role' => 'User Validasi', 'deskripsi' => 'User Validasi']);
    }
}
