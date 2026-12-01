<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
        });
        Schema::create('employees', function (Blueprint $t) {
            $t->id();
            $t->string('employee_no')->unique();
            $t->string('name');
            $t->string('position');
            $t->foreignId('department_id')->constrained();
            $t->string('location');
            $t->string('email');
            $t->string('status');
            $t->date('joined_at');
            $t->unsignedBigInteger('salary');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
        Schema::dropIfExists('departments');
    }
};
