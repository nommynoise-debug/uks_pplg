<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            [
                'name' => 'Tolak Angin 15 ml',
                'category' => 'Obat Herbal',
                'stock' => 10,
                'min_stock' => 12,
                'unit' => 'Sachet',
                'expired_at' => now()->addMonths(16)->toDateString(),
                'description' => 'Untuk masuk angin',
            ],

            [
                'name' => 'Paracetamol 500 mg',
                'category' => 'Antipiretik & Analgesik',
                'stock' => 20,
                'min_stock' => 15,
                'unit' => 'Tablet',
                'expired_at' => now()->addMonths(48)->toDateString(),
                'description' => 'Untuk demam dan nyeri ringan',
            ],

            [
                'name' => 'Ibuprofen 400 mg',
                'category' => 'Antipiretik & Analgesik',
                'stock' => 50,
                'min_stock' => 20,
                'unit' => 'Tablet',
                'expired_at' => now()->addMonths(48)->toDateString(),
                'description' => 'Untuk demam dan nyeri ringan',
            ],

            [
                'name' => 'Oralit 200 4.15 g',
                'category' => 'Pencernaan',
                'stock' => 50,
                'min_stock' => 20,
                'unit' => 'Sachet',
                'expired_at' => now()->addMonths(48)->toDateString(),
                'description' => 'Untuk diare dan sakit perut',
            ],

            [
                'name' => 'Oxycan 500 Cc',
                'category' => 'Pernapasan',
                'stock' => 0,
                'min_stock' => 3,
                'unit' => 'Botol',
                'expired_at' => now()->addMonths(48)->toDateString(),
                'description' => 'Untuk asma yang kambuh',
            ],
        ];

        foreach ($medicines as $medicine) {
            Medicine::updateOrCreate(['name' => $medicine['name']], $medicine);
        }
    }
}
