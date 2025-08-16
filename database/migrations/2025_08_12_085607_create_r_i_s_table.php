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
        Schema::create('ris', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('num_rmp');
            $table->date('date_inscription')->nullable();
            $table->string('libelle', 100)->nullable();
            $table->string('provenance', 100)->nullable();
            $table->string('suite_donnee', 100)->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();
            $table->foreign('num_rmp')->references('num_rmp')->on('rmps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ris');
    }
};
