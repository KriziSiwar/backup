<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnrichTyresTableWithTechnicalData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tyres', function (Blueprint $table) {
            // Données techniques des pneus (inspirées de reifen.com)
            $table->string('speed_index', 3)->nullable()->comment('Indice de vitesse (A8, B, C, D, E, F, G, J, K, L, M, N, P, Q, R, S, T, U, H, V, W, Y, ZR)');
            $table->integer('load_index')->nullable()->comment('Indice de charge (19-122)');
            $table->enum('season', ['summer', 'winter', 'all-season'])->default('all-season')->comment('Saison du pneu');
            $table->enum('brand_category', ['premium', 'brand', 'budget'])->default('brand')->comment('Catégorie de marque');
            $table->decimal('environmental_fee', 5, 2)->default(0.00)->comment('Contribution environnementale en CHF');
            
            // Dimensions et spécifications
            $table->integer('width_mm')->nullable()->comment('Largeur en mm (ex: 195, 205, 225)');
            $table->integer('height_percentage')->nullable()->comment('Hauteur en pourcentage (ex: 55, 60, 65)');
            $table->integer('diameter_inch')->nullable()->comment('Diamètre en pouces (ex: 15, 16, 17, 18, 19)');
            
            // Performance et durabilité
            $table->enum('fuel_efficiency', ['A', 'B', 'C', 'D', 'E', 'F', 'G'])->nullable()->comment('Efficacité énergétique');
            $table->enum('wet_grip', ['A', 'B', 'C', 'D', 'E', 'F', 'G'])->nullable()->comment('Adhérence sur sol mouillé');
            $table->enum('noise_level', ['A', 'B', 'C'])->nullable()->comment('Niveau de bruit');
            $table->integer('noise_db')->nullable()->comment('Bruit en décibels');
            
            // Informations commerciales
            $table->decimal('purchase_price', 8, 2)->nullable()->comment('Prix d\'achat en CHF');
            $table->decimal('selling_price', 8, 2)->nullable()->comment('Prix de vente en CHF');
            $table->string('supplier')->nullable()->comment('Fournisseur (ex: reifen.com)');
            $table->string('supplier_reference')->nullable()->comment('Référence fournisseur');
            
            // Gestion des stocks intelligente
            $table->integer('min_stock_level')->default(2)->comment('Niveau minimum de stock');
            $table->integer('max_stock_level')->default(20)->comment('Niveau maximum de stock');
            $table->integer('reorder_point')->default(5)->comment('Point de réapprovisionnement');
            $table->integer('lead_time_days')->default(7)->comment('Délai de livraison en jours');
            
            // Données IA et prédictives
            $table->decimal('demand_prediction', 8, 2)->nullable()->comment('Prédiction de demande (IA)');
            $table->decimal('optimal_order_quantity', 8, 2)->nullable()->comment('Quantité optimale de commande (IA)');
            $table->timestamp('last_ai_analysis')->nullable()->comment('Dernière analyse IA');
            $table->json('ai_recommendations')->nullable()->comment('Recommandations IA');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tyres', function (Blueprint $table) {
            $table->dropColumn([
                'speed_index', 'load_index', 'season', 'brand_category', 'environmental_fee',
                'width_mm', 'height_percentage', 'diameter_inch',
                'fuel_efficiency', 'wet_grip', 'noise_level', 'noise_db',
                'purchase_price', 'selling_price', 'supplier', 'supplier_reference',
                'min_stock_level', 'max_stock_level', 'reorder_point', 'lead_time_days',
                'demand_prediction', 'optimal_order_quantity', 'last_ai_analysis', 'ai_recommendations'
            ]);
        });
    }
}
