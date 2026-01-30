<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

            // Identité
            $table->string('matricule')->nullable();
            $table->string('prenom')->nullable();
            $table->string('genre')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('nationalite')->nullable();
            // Études
            $table->string('niveau_etude')->nullable();
            $table->string('etablissement')->nullable();
            $table->string('filiere')->nullable();

            // Contact
            $table->string('telephone')->nullable();
            $table->string('compte_facebook')->nullable();
            $table->string('compte_linkedin')->nullable();
            $table->string('autre_compte')->nullable();
            $table->string('telephone_urgence')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->nullable();

            //informations familiales
            $table->string('situation_matrimoniale')->nullable();
            $table->string('nom_personne')->nullable(); //personne a contacter
            $table->string('relation')->nullable(); //relation avec la personne a contacter
            $table->string('telephone_personne')->nullable(); //telephone de la personne a contacter
            $table->string('etat_civil')->nullable();


            // Médias
            $table->string('photo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
