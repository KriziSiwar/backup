<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTyreTechnicalReferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tyre_technical_references', function (Blueprint $table) {
            $table->id();
            
            // Références des indices de vitesse (inspirées de reifen.com)
            $table->string('speed_index', 3)->unique()->comment('Indice de vitesse');
            $table->integer('max_speed_kmh')->comment('Vitesse maximale en km/h');
            $table->string('description')->nullable()->comment('Description de l\'indice');
            
            $table->timestamps();
        });

        Schema::create('tyre_load_references', function (Blueprint $table) {
            $table->id();
            
            // Références des indices de charge (inspirées de reifen.com)
            $table->integer('load_index')->unique()->comment('Indice de charge');
            $table->integer('max_load_kg')->comment('Charge maximale en kg');
            $table->string('description')->nullable()->comment('Description de l\'indice');
            
            $table->timestamps();
        });

        Schema::create('tyre_brands', function (Blueprint $table) {
            $table->id();
            
            // Marques de pneus (inspirées de reifen.com)
            $table->string('name')->unique()->comment('Nom de la marque');
            $table->enum('category', ['premium', 'brand', 'budget'])->comment('Catégorie de la marque');
            $table->string('country')->nullable()->comment('Pays d\'origine');
            $table->text('description')->nullable()->comment('Description de la marque');
            $table->string('website')->nullable()->comment('Site web officiel');
            $table->boolean('is_active')->default(true)->comment('Marque active');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tyre_technical_references');
        Schema::dropIfExists('tyre_load_references');
        Schema::dropIfExists('tyre_brands');
    }
}
