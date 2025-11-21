<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;

use App\Helpers\EncryptionTrait;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    use EncryptionTrait;

    public function run(): void
    {
        $user_name = 'afs@afs.dev';
        $encryptedusername = $this->encryptData($user_name);
        $name = 'Af Sutisna';
        $encryptedname = $this->encryptData($name);

        User::create([
            'id'                => Str::uuid(),
            'username'          => hash('sha256', 'afs@afs.dev'),
            'user_name'         => $encryptedusername,
            'email'             => 'afs@afs.dev',
            'password'          => Hash::make('!123123@Afs'),
            'name'              => $encryptedname,
            'email_verified_at' => date('Y-m-d H:m:s'),
            'roles'             => 1,
            'st_user'           => 'Y'
        ]);
    }
}
