<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Tintin Dumayaca',
                'email' => 'dumayacatintin@gmail.com',
                'phone' => '09389265013',
            ]
        ];

        foreach ($customers as $customer) {
            DB::table('customers')->insert($customer);
        }
    }
}
