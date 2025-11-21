<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Services\SettingModels;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SettingModels::create([
            'id' => 1,
            'title_nav'         => 'Masukkan Judul Pada Navbar',
            'name_apps'         => 'Masukkan Nama Aplikasi/Web',
            'logo_nav'          => 'setting/no-image1.png',
            'logo_page_login'   => 'setting/no-image2.png'
        ]);
    }
}
