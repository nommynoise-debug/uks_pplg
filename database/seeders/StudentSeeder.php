<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'nis' => '543251128', 
                'name' => 'Lulu Ramadhani', 
                'class_name' => 'XI-D', 
                'gender' => 'P', 
                'birth_date' => '2009-09-17', 
                'allergy_notes' => null
            ],

            [
                'nis' => '123456789', 
                'name' => 'Erlyn Syafira', 
                'class_name' => 'XI-D', 
                'gender' => 'P', 
                'birth_date' => '2010-05-01', 
                'allergy_notes' => 'alergi udang'
            ],

            [
                'nis' => '987654321', 
                'name' => 'Evan lee', 
                'class_name' => 'XI-C', 
                'gender' => 'L', 
                'birth_date' => '2010-10-15', 
                'allergy_notes' => null
            ],


        ];

        foreach ($students as $student) {
            Student::updateOrCreate(['nis' => $student['nis']], $student);
        }
    }
}
