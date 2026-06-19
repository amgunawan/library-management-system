<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Angela Melia Gunawan',
                'email' => 'iniiangelaa@gmail.com',
                'password' => Hash::make('angela123'),
                'phone' => '081230300020',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Steven Ongkowidjojo',
                'email' => 'stevenong902@gmail.com',
                'password' => Hash::make('steven123'),
                'phone' => '081216970038',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Odylia Gweeeneth Gunawan',
                'email' => 'odyliagweeneth@gmail.com',
                'password' => Hash::make('gweeneth123'),
                'phone' => '0858065665555',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
