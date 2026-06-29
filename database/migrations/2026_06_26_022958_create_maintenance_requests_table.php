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
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade');
            $table->string('title');

            $table->text('description');

            $table->enum('priority',[
                'Low',
                'Medium',
                'High',
                'Emergency'
            ])->default('Medium');

            $table->enum('status',[
                'Pending',
                'In Progress',
                'Completed'
            ])->default('Pending');

            $table->date('requested_date');

            $table->date('completed_date')->nullable();                        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
