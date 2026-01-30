<?php

use App\Models\Stagiaire;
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
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Stagiaire::class)->constrained()->cascadeOnDelete();
            $table->string('semaine');
            $table->string('fichier_rapport');
            $table->text('commentaire')->nullable();
            $table->enum('statut', ['soumis', 'corrige'])->default('soumis');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
