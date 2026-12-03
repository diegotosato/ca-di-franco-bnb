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
        Schema::create('richieste_contatto', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->string('email', 150);
            $table->date('data_arrivo')->nullable();
            $table->text('messaggio');
            $table->boolean('letta')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('richieste_contatto');
    }
};
