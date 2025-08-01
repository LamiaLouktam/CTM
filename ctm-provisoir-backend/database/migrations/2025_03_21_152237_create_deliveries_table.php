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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('code_delivery')->unique();
            $table->timestamp('dateTimeDelivery')->useCurrent();
            $table->string('statut');
            $table->string('type');
            $table->string('construction_site');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('cascade');
            $table->integer('N_lines');
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
            $table->integer('print_count')->default(0);
            $table->unsignedBigInteger('site_code')->nullable();
            $table->string('external_driver_name')->nullable(); // Nom du chauffeur externe (par défaut "TC")
            $table->string('external_customer_name')->nullable(); // Nom du client externe (par défaut "TC")
            $table->string('external_vehicle_registration')->nullable(); // Matricule du véhicule externe
            $table->boolean('is_created_sync')->default(false);
            $table->boolean('is_update_sync')->default(true);
            $table->string('customer_code')->nullable();
            $table->string('customer_social_reason')->nullable();

            //denormalized_fields:
            // Chauffeur
            $table->string('driver_matricule')->nullable();
            $table->string('driver_name')->nullable();

            // Véhicule
            $table->string('vehicle_matricule')->nullable();
            $table->string('vehicle_type')->nullable();
            $table->decimal('vehicle_capacity')->nullable();

            for ($i = 1; $i <= 2; $i++) {
                $table->string("product_{$i}_code")->nullable();
                $table->text("product_{$i}_description")->nullable();
                $table->decimal("product_{$i}_quantity", 8, 2)->nullable();
                $table->string("product_{$i}_unit")->nullable();
            }

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
