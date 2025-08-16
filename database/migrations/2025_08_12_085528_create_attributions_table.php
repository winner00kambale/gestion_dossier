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
        Schema::create('attributions', function (Blueprint $table) {
            $table->id('id_attrib');
            $table->unsignedBigInteger('num_prev');
            $table->unsignedBigInteger('matricule');
            $table->timestamps();
            $table->foreign('num_prev')->references('num_prev')->on('prevenus')->onDelete('cascade');
            $table->foreign('matricule')->references('matricule')->on('omps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attributions');
    }
};
