<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'parent_phone')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('parent_phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'parent_phone')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('parent_phone', 25)->nullable();
            });
        }
    }
};
