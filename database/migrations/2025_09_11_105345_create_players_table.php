<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->integer('age');
            $table->integer('bib')->nullable(); // numéro de maillot
            $table->integer('height')->nullable();
            $table->integer('weight')->nullable();
            $table->string('image')->nullable();
            $table->string('position'); // ex: "ATT", "DEF"
            $table->decimal('speed', 5, 2)->nullable();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
