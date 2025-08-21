<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('status_monitor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sensor_data_id')->constrained('sensor_data')->onDelete('cascade');
            $table->string('status_ketinggian_air');
            $table->string('status_curah_hujan');
            $table->string('status_debit_air');
            $table->string('status_banjir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_monitor');
    }
};
