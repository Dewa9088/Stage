<?php

use App\Models\User;
use App\Models\Offre;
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
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Offre::class)->constrained()->cascadeOnDelete();

            // Informations complémentaires
            $table->string('disponibilite')->nullable(); // ex: immédiate, 1 mois
            $table->integer('duree_stage')->nullable(); // en mois
            $table->date('date_debut_souhaitee')->nullable();
            $table->string('description')->nullable();

            // Statut de la candidature
            $table->enum('status', [
                'soumise',
                'en_cours',
                'acceptee',
                'refusee'
            ])->default('en_cours');

            // Multi-step
            $table->integer('step')->default(1); // étape actuelle
            $table->boolean('is_completed')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
