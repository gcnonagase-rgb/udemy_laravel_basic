<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tests')->insert([
            [
                'text' => 'sample1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'text' => 'sample2',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);//
    }
}
