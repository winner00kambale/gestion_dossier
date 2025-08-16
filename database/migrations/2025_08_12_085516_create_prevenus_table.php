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
        Schema::create('prevenus', function (Blueprint $table) {
            $table->id('num_prev');
            $table->string('nom', 50)->nullable();
            $table->string('post_nom', 50)->nullable();
            $table->string('prenom', 50)->nullable();
            $table->char('sexe', 1)->nullable();
            $table->string('telephone', 15)->nullable();
            $table->string('adresse', 150)->nullable();
            $table->string('profession', 50)->nullable();
            $table->string('nationalite', 50)->nullable();
            $table->string('etat_civil', 20)->nullable();
            $table->string('conjoint', 50)->nullable();
            $table->integer('nbr_enfants')->nullable();
            $table->string('lieu_naiss', 50)->nullable();
            $table->date('date_naiss')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prevenus');
    }
};
