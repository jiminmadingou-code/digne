<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // vidange, freins, pneus, revision, autre
            $table->text('description');
            $table->integer('mileage_at_service');
            $table->decimal('cost', 10, 2)->default(0);
            $table->string('mechanic_name');
            $table->string('parts_replaced')->nullable();
            $table->string('blockchain_hash')->nullable();
            $table->date('service_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
