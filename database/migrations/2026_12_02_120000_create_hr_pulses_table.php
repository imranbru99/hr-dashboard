<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_pulses', function (Blueprint $table) {
            $table->id();
            $table->string('month');
            $table->unsignedInteger('headcount')->default(0);
            $table->unsignedInteger('open_roles')->default(0);
            $table->unsignedInteger('out_week')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_pulses');
    }
};
