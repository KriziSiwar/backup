<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('chassis_number')->unique();
            $table->string('registration_number')->nullable();
            $table->string('brand')->default('Mercedes-Benz');
            $table->string('model');
            $table->string('class')->nullable();
            $table->string('owner_first_name');
            $table->string('owner_last_name');
            $table->string('owner_phone')->nullable();
            $table->string('owner_email')->nullable();
            $table->enum('status', ['en_stock', 'destocke', 'archive'])->default('en_stock');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
}
