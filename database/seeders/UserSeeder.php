<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Yuasafood',
            'email' => 'admin@yuasafood.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'alamat' => 'krasak',
            'kontak' => '085156384082',
        ]);

        User::create([
            'name' => 'Pengirim Satu',
            'email' => 'pengirim@yuasafood.com',
            'password' => Hash::make('password'),
            'role' => 'pengirim',
            'alamat' => 'jalantara',
            'kontak' => '082374876520',
        ]);
    }
}
