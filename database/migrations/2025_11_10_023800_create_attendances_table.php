<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->date('date');
            $table->dateTime('check_in')->nullable();
            $table->string('check_in_location')->nullable();
            $table->string('check_in_ip')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->string('check_out_location')->nullable();
            $table->string('check_out_ip')->nullable();
            $table->enum('status', ['present', 'late', 'absent', 'leave', 'sick', 'permission'])->default('present');
            $table->integer('late_duration')->default(0);
            $table->decimal('work_hours', 5, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
