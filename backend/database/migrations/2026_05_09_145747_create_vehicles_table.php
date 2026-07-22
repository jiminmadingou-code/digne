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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vin')->unique();
            $table->string('model');
            $table->string('brand');
            $table->integer('year');
            $table->integer('mileage')->default(0);
            $table->string('status')->default('disponible'); // disponible, en_mission, en_panne, maintenance
            $table->string('driver_name')->nullable();
            $table->string('blockchain_hash')->nullable();
            $table->double('fuel_consumption')->default(0);
            $table->date('insurance_expiry')->nullable();
            $table->date('technical_control_expiry')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->string('plate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};