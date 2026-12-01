<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'blood_type')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('blood_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'blood_type')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('blood_type', 5)->nullable();
            });
        }
    }
};
