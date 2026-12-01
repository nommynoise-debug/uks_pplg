<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('visit_code', 35)->unique();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('medicine_id')->nullable()->constrained('medicines', 'code')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('visited_at');
            $table->text('complaint');
            $table->string('diagnosis', 150)->nullable();
            $table->text('action_taken')->nullable();
            $table->unsignedInteger('medicine_qty')->default(0);
            $table->enum('status', ['dirawat', 'selesai', 'dirujuk'])->default('selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
