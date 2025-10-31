<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('shops')->insert([
            ['name' => '渋谷店','area_id' => 1],
            ['name' => '新宿店','area_id' => 1],
            ['name' => '梅田店','area_id' => 2],
            ['name' => '心斎橋店','area_id' => 2],
            ['name' => '栄店','area_id' => 3],
            ['name' => '名駅店','area_id' => 3]
        ]); //
    }
}
