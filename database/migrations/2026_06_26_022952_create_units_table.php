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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->onDelete('cascade');

            $table->string('unit_number');

            $table->integer('floor')->nullable();

            $table->integer('bedrooms')->default(1);

            $table->integer('bathrooms')->default(1);

            $table->decimal('rent_amount',10,2);

            $table->decimal('deposit_amount',10,2)->default(0);

            $table->enum('status',[
                'Vacant',
                'Occupied',
                'Reserved',
                'Maintenance'
            ])->default('Vacant');            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
