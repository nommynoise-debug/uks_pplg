<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('medicines', 'id') || Schema::hasColumn('medicines', 'code')) {
            return;
        }

        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['medicine_id']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE medicines CHANGE id code BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        } else {
            Schema::table('medicines', function (Blueprint $table) {
                $table->renameColumn('id', 'code');
            });
        }

        Schema::table('visits', function (Blueprint $table) {
            $table->foreign('medicine_id')->references('code')->on('medicines')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('medicines', 'code') || Schema::hasColumn('medicines', 'id')) {
            return;
        }

        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['medicine_id']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE medicines CHANGE code id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        } else {
            Schema::table('medicines', function (Blueprint $table) {
                $table->renameColumn('code', 'id');
            });
        }

        Schema::table('visits', function (Blueprint $table) {
            $table->foreign('medicine_id')->references('id')->on('medicines')->nullOnDelete();
        });
    }
};
