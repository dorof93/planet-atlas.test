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
        Schema::create('planets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('num')->nullable()->index();
            $table->float('diameter')->nullable();
            $table->float('dist_sun_min')->nullable();
            $table->float('dist_sun_max')->nullable();
            $table->float('dist_earth_min')->nullable();
            $table->float('dist_earth_max')->nullable();
            $table->float('day')->nullable();
            $table->float('year')->nullable();
            $table->integer('temp_min')->nullable();
            $table->integer('temp_avg')->nullable();
            $table->integer('temp_max')->nullable();
            $table->text('atm')->nullable();
            $table->float('atm_press')->nullable();
            $table->integer('qty_sat_lg')->nullable();
            $table->integer('qty_sat_sm')->nullable();
            $table->integer('mass')->nullable();
            $table->float('g')->nullable();
            $table->string('disc_time')->nullable();
            $table->string('disc_author')->nullable();
            $table->integer('type')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('satellites', function (Blueprint $table) {
            $table->id();
            $table->integer('planet_id');
            $table->string('name');
            $table->integer('num')->nullable()->index();
            $table->float('diameter')->nullable();
            $table->float('dist_planet_min')->nullable();
            $table->float('dist_planet_max')->nullable();
            $table->float('day')->nullable();
            $table->integer('temp_min')->nullable();
            $table->integer('temp_avg')->nullable();
            $table->integer('temp_max')->nullable();
            $table->text('atm')->nullable();
            $table->float('atm_press')->nullable();
            $table->integer('mass')->nullable();
            $table->float('g')->nullable();
            $table->string('disc_time')->nullable();
            $table->string('disc_author')->nullable();
            $table->integer('type')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('entity');
            $table->integer('entity_id');
            $table->string('path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planets');
        Schema::dropIfExists('satellites');
        Schema::dropIfExists('images');
    }
};
