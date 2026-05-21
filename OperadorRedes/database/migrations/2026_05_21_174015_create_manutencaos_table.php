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
        Schema::create('manutencaos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('equipamento_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('funcionario');
                

            $table->enum('status', [
                    'Operacional',
                    'Em manutenção',
                    'Preventiva pendente',
                    'Crítico',
                    'Offline'
            ])->default('Operacional');

            $table->date('data_preventiva');

            $table->text('observacao')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manutencaos');
    }
};