<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Services\StatusModels;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusModels::create([
            'status'    => 'N',
            'deskripsi' => 'Tidak']);

        StatusModels::create([
            'status'    => 'Y',
            'deskripsi' => 'Ya'
        ]);
    }
}
