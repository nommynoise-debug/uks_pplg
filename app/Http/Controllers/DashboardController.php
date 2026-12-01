<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Student;
use App\Models\Visit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();
        $totalMedicines = Medicine::count();
        $totalVisits = Visit::count();
        $todayVisits = Visit::whereDate('visited_at', today())->count();
        $activeInUks = Visit::where('status', 'dirawat')->count();
        $lowStockMedicines = Medicine::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartValues[] = Visit::whereDate('visited_at', $date)->count();
        }

        $topMedicines = Visit::select('medicine_id', DB::raw('COUNT(*) as total_uses'), DB::raw('SUM(medicine_qty) as total_qty'))
            ->whereNotNull('medicine_id')
            ->groupBy('medicine_id')
            ->with('medicine')
            ->orderByDesc('total_uses')
            ->limit(5)
            ->get();

        $recentVisits = Visit::with(['student', 'medicine'])
            ->latest('visited_at')
            ->limit(6)
            ->get(); 

        
        $statusStats = [
            'selesai' => Visit::where('status', 'selesai')->count(),
            'dirawat' => Visit::where('status', 'dirawat')->count(),
            'dirujuk' => Visit::where('status', 'dirujuk')->count(),
        ];

        return view('dashboard', compact(
            'totalStudents',
            'totalMedicines',
            'totalVisits',
            'todayVisits',
            'activeInUks',
            'lowStockMedicines',
            'chartLabels',
            'chartValues',
            'topMedicines',
            'recentVisits',
            'statusStats'
        ));
    }
}
