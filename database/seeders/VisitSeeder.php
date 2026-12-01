<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Student;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::pluck('id', 'nis');
        $medicineIds = Medicine::pluck('code')->all();
        $officerId = User::first()?->id;

        $records = [
            [
                'days_ago' => 1,
                'hour' => 8,
                'nis' => '543251128',
                'medicine_id' => 1,
                'qty' => 1,
                'complaint' => 'Pusing dan badan terasa hangat setelah upacara bendera',
                'diagnosis' => 'Demam ringan',
                'action' => 'Kompres hangat, istirahat 30 menit, pemberian Paracetamol',
                'status' => 'selesai'
            ],

        ];

        foreach ($records as $index => $rec) {
            $studentId = $students[$rec['nis']] ?? null;
            $medicineId = in_array($rec['medicine_id'], $medicineIds, true) ? $rec['medicine_id'] : null;
            if (!$studentId || !$medicineId) {
                continue;
            }

           
            $visitedAt = now()->subDays($rec['days_ago'])->setTime($rec['hour'], ($index * 7) % 55);
            $code = 'KNJ-' . $visitedAt->format('Ymd') . '-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);

            Visit::updateOrCreate(
                ['visit_code' => $code],
                [
                    'student_id' => $studentId,
                    'medicine_id' => $medicineId,
                    'user_id' => $officerId,
                    'visited_at' => $visitedAt,
                    'complaint' => $rec['complaint'],
                    'diagnosis' => $rec['diagnosis'],
                    'action_taken' => $rec['action'],
                    'medicine_qty' => $rec['qty'],
                    'status' => $rec['status'],
                ]
            );
        }
    }
}
