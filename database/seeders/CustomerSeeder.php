<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {

        $customers = [
            [
                'first_name' => 'Senku',
                'last_name' => 'Ishi',
                'email' => 'senku@gmail.com',
                'password' => 'senku123',
            ],
            [
                'first_name' => 'Sakamoto',
                'last_name' => 'Man',
                'email' => 'saka@gmail.com',
                'password' => 'sakamoto123',
            ],
            [
                'first_name' => 'Roy',
                'last_name' => 'Mustang',
                'email' => 'adminstore3@gmail.com',
                'password' => 'mustang123',
            ],
        ];

        foreach ($customers as $cus) {
            if (! Customer::where('email', $cus['email'])->first()) {
                Customer::create($cus);
            }
        }
    }
}
