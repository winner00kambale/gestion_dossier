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
        Schema::create('ross', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('num_rmp');
            $table->unsignedBigInteger('code_objet');
            $table->integer('quantite')->nullable();
            $table->string('nom_proprietaire', 100)->nullable();
            $table->date('date_entree')->nullable();
            $table->string('lieu_de_garde', 100)->nullable();
            $table->string('destinataire', 100)->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('num_rmp')->references('num_rmp')->on('rmps')->onDelete('cascade');
            $table->foreign('code_objet')->references('code_objet')->on('objet_saisis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ross');
    }
};
