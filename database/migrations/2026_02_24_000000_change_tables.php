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
        Schema::table('planets', function (Blueprint $table) {
            $table->text('note')->nullable()->after('type');
            $table->string('symbol')->nullable()->after('type');
            $table->string('map')->nullable()->after('type');
            $table->float('axial_tilt')->nullable()->after('type');
            $table->float('ap_magnitude')->nullable()->after('type');
        });
        Schema::table('satellites', function (Blueprint $table) {
            $table->text('note')->nullable()->after('type');
            $table->string('symbol')->nullable()->after('type');
            $table->string('map')->nullable()->after('type');
            $table->float('axial_tilt')->nullable()->after('type');
            $table->float('ap_magnitude')->nullable()->after('type');
        });
        Schema::table('satellites', function (Blueprint $table) {
            $table->dropColumn(['num', 'type']);
        });
        Schema::table('images', function (Blueprint $table) {
            $table->text('capture')->after('path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('planets', function (Blueprint $table) {
            $table->dropColumn(['axial_tilt', 'ap_magnitude', 'symbol', 'map', 'note']);
        });
        Schema::table('satellites', function (Blueprint $table) {
            $table->dropColumn(['axial_tilt', 'ap_magnitude', 'symbol', 'map', 'note']);
        });
        Schema::table('satellites', function (Blueprint $table) {
            $table->integer('num')->nullable()->index();
            $table->integer('type')->nullable();
        });
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['capture']);
        });
    }
};
