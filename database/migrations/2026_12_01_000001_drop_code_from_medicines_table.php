<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('medicines', 'id') && Schema::hasColumn('medicines', 'code')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->dropUnique(['code']);
                $table->dropColumn('code');
            });
        }

        if (Schema::hasColumn('medicines', 'form')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->string('form', 50)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('medicines', 'code')) {
            Schema::table('medicines', function (Blueprint $table) {
                $table->string('code', 30)->nullable()->after('id');
            });
        }
    }
};
