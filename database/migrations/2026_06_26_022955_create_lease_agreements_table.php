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
        Schema::create('lease_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade');

            $table->string('lease_number')->unique();

            $table->date('start_date');

            $table->date('end_date');

            $table->decimal('monthly_rent',10,2);

            $table->decimal('security_deposit',10,2)->default(0);

            $table->enum('status',[
                'Active',
                'Expired',
                'Terminated'
            ])->default('Active');            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lease_agreements');
    }
};
