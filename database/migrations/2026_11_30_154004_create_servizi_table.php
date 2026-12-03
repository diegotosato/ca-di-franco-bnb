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
        Schema::create('servizi', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('descrizione', 255);
            $table->boolean('incluso')->default(true);
            $table->decimal('costo_extra', 6, 2)->nullable()->default(0.00);
            $table->string('icona', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servizi');
    }
};
