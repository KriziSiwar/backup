<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTyresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tyres', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id');
            $table->unsignedBigInteger('locker_id')->nullable();
            $table->string('equipment_type'); // roues hiver, roues été, etc.
            $table->string('front_tyres_dimension')->nullable();
            $table->string('rear_tyres_dimension')->nullable();
            $table->string('wheels_type')->nullable(); // alu, acier, etc.
            
            // Usure des pneus (1-10)
            $table->integer('front_dr_int')->default(6);
            $table->integer('front_dr_ext')->default(6);
            $table->integer('front_g_int')->default(6);
            $table->integer('front_g_ext')->default(6);
            $table->integer('rear_dr_int')->default(6);
            $table->integer('rear_dr_ext')->default(6);
            $table->integer('rear_g_int')->default(6);
            $table->integer('rear_g_ext')->default(6);
            
            $table->string('qr_code')->nullable();
            $table->enum('status', ['en_stock', 'destocke', 'archive'])->default('en_stock');
            $table->timestamp('stored_at')->nullable();
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('locker_id')->references('id')->on('lockers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tyres');
    }
}
