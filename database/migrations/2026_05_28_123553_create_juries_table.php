<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('juries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('soutenance_id')->constrained()->onDelete('cascade');
            $table->foreignId('enseignant_id')->constrained('users')->onDelete('cascade');

            $table->string('role_jury'); // president, directeur, rapporteur

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('juries');
    }
};