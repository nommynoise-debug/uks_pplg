<?php

namespace App\Http\Middleware;

use App\Models\Student;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $studentId = $request->session()->get('student_portal_id');

        if (!$studentId || !Student::whereKey($studentId)->exists()) {
            $request->session()->forget('student_portal_id');

            return redirect()->route('student.login')
                ->with('warning', 'Silakan masuk menggunakan Nama dan NIS Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
