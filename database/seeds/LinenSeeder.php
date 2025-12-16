<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $linenItems = [
            ['name' => 'Bed sheets'],
            ['name' => 'Pillowcases'],
            ['name' => 'Duvet covers'],
            ['name' => 'Blankets'],
            ['name' => 'Mattress protectors'],
            ['name' => 'Bath towels'],
            ['name' => 'Hand towels'],
            ['name' => 'Face towels'],
            ['name' => 'Washcloths'],
            ['name' => 'Bath mats'],
            ['name' => 'Tablecloths'],
            ['name' => 'Napkins'],
            ['name' => 'Curtains'],
            ['name' => 'Shower curtains'],
            ['name' => 'Robes'],
            ['name' => 'Slippers'],
            ['name' => 'Laundry bags'],
        ];

        foreach ($linenItems as $item) {
            DB::table('linen_type')->insert($item);
        }
    }
}
