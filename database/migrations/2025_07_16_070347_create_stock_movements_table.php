<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockMovementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('tyre_id');
            $table->unsignedBigInteger('locker_id')->nullable();
            $table->unsignedBigInteger('user_id'); // Collaborateur qui effectue l'opération
            $table->enum('type', ['entree', 'sortie']);
            $table->enum('status', ['en_stock', 'destocke', 'archive'])->default('en_stock');
            $table->date('movement_date');
            $table->text('notes')->nullable();
            $table->string('qr_code')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('tyre_id')->references('id')->on('tyres')->onDelete('cascade');
            $table->foreign('locker_id')->references('id')->on('lockers')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
}
