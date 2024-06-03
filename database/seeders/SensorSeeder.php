<?php

namespace Database\Seeders;

use Faker\Generator;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SensorSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(Generator $faker): void
  {
    DB::table('sensors')->insert([
      'code' => 'SPRINTY-' . Str::upper(Str::random(10)),
      'type' => 'Water Sensor'
    ]);
  }
}
