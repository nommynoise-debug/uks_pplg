<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;

class MedicineCategorySeeder extends Seeder
{
    public function run(): void
    {
        MedicineCategory::where('name', 'Herbal & Luar')->delete();

        $defaults = [
            'Antipiretik & Analgesik',
            'Pencernaan',
            'Antiseptik & P3K',
            'Vitamin & Suplemen',
            'Obat Herbal',
            'Obat Luar',
            'Antialergi',
            'Pernapasan',
            'Lainnya',
        ];

        foreach ($defaults as $name) {
            MedicineCategory::firstOrCreate(['name' => $name]);
        }

        Medicine::where('name', 'like', '%Minyak Kayu Putih%')->where('category', 'Herbal & Luar')->update(['category' => 'Obat Luar']);
        Medicine::where('category', 'Herbal & Luar')->update(['category' => 'Obat Herbal']);
    }
}
