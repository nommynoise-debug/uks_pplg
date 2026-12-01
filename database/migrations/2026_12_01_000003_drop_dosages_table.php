<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('visits') && Schema::hasColumn('visits', 'dosage_id')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->dropForeign(['dosage_id']);
                $table->dropColumn('dosage_id');
            });
        }

        Schema::dropIfExists('dosages');
    }

    public function down(): void
    {
        if (!Schema::hasTable('dosages')) {
            Schema::create('dosages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('medicine_id');
                $table->string('dosage_name');
                $table->string('amount');
                $table->string('frequency');
                $table->string('instruction')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->foreign('medicine_id')->references('code')->on('medicines')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('visits') && !Schema::hasColumn('visits', 'dosage_id')) {
            Schema::table('visits', function (Blueprint $table) {
                $table->foreignId('dosage_id')->nullable()->constrained('dosages')->nullOnDelete();
            });
        }
    }
};
