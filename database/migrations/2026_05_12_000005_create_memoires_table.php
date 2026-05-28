<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoires', function (Blueprint $table) {

            $table->id();

            // étudiant
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // encadreur
            $table->foreignId('encadreur_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('fichier')->nullable();

            $table->integer('version')->default(1);

            $table->enum('statut', [
                'brouillon',
                'soumis',
                'en_revision',
                'valide',
                'rejete'
            ])->default('brouillon');

            $table->integer('progression')->default(0);

            $table->timestamp('date_depot')->nullable();
            $table->text('motif_rejet')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoires');
    }
};