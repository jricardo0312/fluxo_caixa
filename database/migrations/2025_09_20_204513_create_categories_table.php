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
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Equivalente a BIGINT UNSIGNED NOT NULL AUTO_INCREMENT
            $table->string('name'); // VARCHAR(255) NOT NULL
            $table->enum('type', ['revenue', 'expense']); // ENUM com os valores especificados
            $table->foreignId('user_id') // BIGINT UNSIGNED NOT NULL
                ->constrained() // Cria a foreign key
                ->onDelete('cascade'); // ON DELETE CASCADE
            $table->timestamps(); // created_at e updated_at TIMESTAMP NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
