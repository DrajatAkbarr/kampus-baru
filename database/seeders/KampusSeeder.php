<?php

namespace Database\Seeders;

use App\Support\KampusData;
use Illuminate\Database\Seeder;

class KampusSeeder extends Seeder
{
    public function run(): void
    {
        $data = new KampusData(300);
        $data->wipe();
        $data->run();
    }
}
