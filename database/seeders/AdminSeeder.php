<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {

        $admins = [
            [
                'name' => 'Admin 1',
                'email' => 'adminstore1@gmail.com',
                'password' => 'admin1pass',
            ],
            [
                'name' => 'Admin 2',
                'email' => 'adminstore2@gmail.com',
                'password' => 'admin2pass',
            ],
            [
                'name' => 'Admin 3',
                'email' => 'adminstore3@gmail.com',
                'password' => 'admin3pass',
            ],
        ];

        foreach ($admins as $admin) {
            if(!User::where('email', $admin['email'])->first()){
                User::create($admin);
            }
        }
    }
}
