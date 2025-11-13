<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('employee_number')->unique();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone', 20);
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->text('address');
            $table->string('id_card_number', 20)->unique();
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade'); // ← FIX INI
            $table->foreignId('position_id')->constrained('positions')->onDelete('cascade'); // ← TAMBAHIN 'positions'
            $table->enum('employment_status', ['probation', 'permanent', 'contract', 'resigned'])->default('probation');
            $table->date('join_date');
            $table->date('permanent_date')->nullable();
            $table->date('resign_date')->nullable();
            $table->string('photo')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
