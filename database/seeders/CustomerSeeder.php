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
        DB::table('customers')->insert([
            'nama_customer' => 'John Doe',
            'kendala' => '--',
            'status' => 'CP RNA',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta',
            'no_telp' => '081234567890'
        ]);
    }
}
