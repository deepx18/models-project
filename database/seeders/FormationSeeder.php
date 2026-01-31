<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;


class FormationSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('formations')->insert([
            'titre' => "Shit",
            'description' => "Shit",
            'duree' => Date::now()->format('Y-m-d'),

        ]);
    }
}
