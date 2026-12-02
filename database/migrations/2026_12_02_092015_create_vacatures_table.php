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
    Schema::create('vacatures', function (Blueprint $table) {
        $table->id();
        $table->string('titel');
        $table->mediumText('beschrijving');
        $table->integer('uren_per_week');
        $table->integer('minimumleeftijd');
        $table->integer('uurloon')->nullable(); // in centen, NULL = uurloon in overleg
        $table->foreignId('branche_id')->constrained();
        $table->foreignId('bedrijf_id')->constrained('bedrijven');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacatures');
    }
};
