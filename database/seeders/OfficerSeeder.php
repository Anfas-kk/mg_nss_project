<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Officer;

class OfficerSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            'VICE-CHANCELLOR',
            'REGISTRAR',
            'NSS PROGRAMME CO-ORDINATOR'
        ];

        foreach ($designations as $designation) {
            Officer::updateOrCreate(
                ['designation' => $designation],
                []
            );
        }
    }
}