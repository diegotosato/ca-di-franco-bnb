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
        Schema::create('camere', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('slug', 120)->unique();
            $table->text('descrizione');
            $table->unsignedTinyInteger('capienza_max');
            $table->decimal('prezzo_notte', 8, 2);
            $table->unsignedSmallInteger('metri_quadri')->nullable();
            $table->string('caratteristiche', 255)->nullable();
            $table->boolean('adatta_famiglie')->default(false);
            $table->boolean('attiva')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camere');
    }
};
