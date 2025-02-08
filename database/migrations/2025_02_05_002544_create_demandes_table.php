<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDemandesTable extends Migration
{
    public function up()
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id'); // Clé étrangère vers la table users
            $table->string('type'); // Type de demande (congé, absence, etc.)
            $table->text('motif')->nullable(); // Motif de la demande
            $table->date('date_debut'); // Date de début
            $table->date('date_fin'); // Date de fin
            $table->enum('etat', ['en attente', 'acceptée', 'refusée'])->default('en attente'); // Statut
            $table->string('justificatif')->nullable(); // Fichier justificatif
            $table->timestamps();

            // Relation avec la table users
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('demandes');
    }
}
