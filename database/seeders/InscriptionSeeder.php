<?php

namespace Database\Seeders;

use App\Models\FormationModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;


class InscriptionSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('inscriptions')->insert([
            'nom_apprenant' => "Shit",
            'email' => "Shit@shit",
            'date_inscription' => Date::now()->format('Y-m-d'),
            'formation_id' => FormationModel::inRandomOrder()->first()->id,
        ]);
    }
}
