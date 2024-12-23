<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => "latifaomar123@gmail.com"
        ],[
            "name" => 'Admin',
            "role" => 'admin',
            "password"=>bcrypt('@123latifa'), //Latifa Omar
        ]);

        User::updateOrCreate(
            ['email' => 'essamomar123@gmail.com'],
            [
                'name' => 'Cashier User',
                'role' => 'cashier',
                'password' => bcrypt('@123essam'),
            ]);
    }
}
