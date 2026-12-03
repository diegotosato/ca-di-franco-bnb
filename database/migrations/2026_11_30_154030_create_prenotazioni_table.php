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
        Schema::create('prenotazioni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camera_id')
                ->constrained('camere')
                ->cascadeOnDelete();
            $table->string('nome_ospite', 120);
            $table->string('email_ospite', 150);
            $table->unsignedTinyInteger('numero_ospiti');
            $table->date('check_in');
            $table->date('check_out');
            $table->enum('stato', ['confermata', 'in_attesa', 'cancellata'])->default('confermata');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prenotazioni');
    }
};
