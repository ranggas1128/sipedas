<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class securityTableSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
   
        {
            DB::table('security')->insert([
                'id_security' => '1',
                'username' => 'satpams',
                'password' => Hash::make('satpams'),
                'nama' => 'tono'
            ]);
        }
   
}
