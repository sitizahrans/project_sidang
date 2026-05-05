<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class WorkOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('work_orders')->insert([
            'nama_customer' => 'John Doe',
            'nama_teknisi' => 'Bagaskara',
            'nama_user' => 'Siti Zahra',
            'tanggal' => now(),
            'status' => 'Proses',
            'kendala' => '--',
            'tindakan' => '--',
        ]);
    }
}
