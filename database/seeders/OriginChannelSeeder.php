<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OriginChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $canais = ['SMS', 'USSD', 'AGENT', 'PHYSICAL'];
    foreach ($canais as $canal) {
        \App\Models\OriginChannel::updateOrCreate(['name' => $canal]);
    }
}
}
