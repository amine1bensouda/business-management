<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductVariantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Ex: "Rouge", "Grand", "XL"
            $table->string('attribute'); // Ex: "Couleur", "Taille", "Matériau"
            $table->string('value'); // Ex: "Rouge", "L", "Coton"
            $table->decimal('price_modifier', 8, 2)->default(0); // Modification de prix
            $table->integer('stock_modifier')->default(0); // Modification de stock
            $table->string('sku_suffix')->nullable(); // Suffixe pour le SKU
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['product_id', 'attribute']);
            $table->unique(['product_id', 'attribute', 'value']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_variants');
    }
}






