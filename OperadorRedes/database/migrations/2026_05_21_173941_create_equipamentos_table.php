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
        Schema::create('equipamentos', function (Blueprint $table) {

            $table->id();

            $table->string('nome_funcionario');

            $table->string('mac_andress', 17)->unique();

            $table->string('endereco_ip', 45);

            $table->enum('voltagem', [
                '110V',
                '220V',
                'BIVOLT'
            ]);

            $table->integer('codigo');

            $table->string('fabricante');

            $table->decimal('preco', 8, 2);

            $table->integer('quantidade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};