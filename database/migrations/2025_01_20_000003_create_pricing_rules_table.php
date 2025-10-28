<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePricingRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['percentage', 'fixed_amount', 'bulk_discount', 'category_discount', 'client_discount']);
            $table->decimal('value', 10, 2); // Valeur de la remise
            $table->decimal('minimum_amount', 10, 2)->nullable(); // Montant minimum pour appliquer la règle
            $table->integer('minimum_quantity')->nullable(); // Quantité minimum pour appliquer la règle
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('conditions')->nullable(); // Conditions supplémentaires
            $table->timestamps();
            
            $table->index(['type', 'is_active']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pricing_rules');
    }
}






