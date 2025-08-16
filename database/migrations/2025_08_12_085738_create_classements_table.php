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
        Schema::create('classements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('num_dossier');
            $table->unsignedBigInteger('code_classeur');
            $table->timestamps();

            $table->foreign('num_dossier')->references('num_dossier')->on('res')->onDelete('cascade');
            $table->foreign('code_classeur')->references('code_classeur')->on('classeurs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classements');
    }
};
