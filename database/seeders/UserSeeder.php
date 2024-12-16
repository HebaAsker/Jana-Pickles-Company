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
            'email' => "user@admin.com"
        ],[
            "name" => 'Admin',
            "role" => 'admin',
            "password"=>bcrypt('LaOmarTifa'), //Latifa Omar
        ]);

        User::updateOrCreate(
            ['email' => 'cashier@example.com'],
            [
                'name' => 'Cashier User',
                'role' => 'cashier',
                'password' => bcrypt('cashierpassword'),
            ]);
    }
}
