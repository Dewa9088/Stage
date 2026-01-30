<?php

use App\Models\Encadreur;
use App\Models\Offre;
use App\Models\Stagiaire;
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
        Schema::create('stages', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Stagiaire::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignIdFor(Offre::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->string('entreprise');
            $table->string('theme_stage');

            $table->date('date_debut');
            $table->date('date_fin');

            $table->integer('annee');

            $table->enum('statut_stage', [
                'en_cours',
                'termine',
                'abandonne'
            ])->default('en_cours');

            $table->decimal('note_finale', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
