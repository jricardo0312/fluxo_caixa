<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('transactions', function (Blueprint $table) {
    //         $table->id(); // BIGINT UNSIGNED NOT NULL AUTO_INCREMENT
    //         $table->text('description'); // TEXT NOT NULL
    //         $table->decimal('amount', 10, 2); // DECIMAL(10, 2) NOT NULL
    //         $table->enum('type', ['revenue', 'expense']); // ENUM('revenue', 'expense') NOT NULL
    //         $table->date('date'); // DATE NOT NULL
    //         $table->foreignId('category_id') // BIGINT UNSIGNED
    //             ->nullable() // Permite valores NULL
    //             ->constrained()
    //             ->onDelete('set null'); // ON DELETE SET NULL
    //         $table->foreignId('user_id') // BIGINT UNSIGNED NOT NULL
    //             ->constrained()
    //             ->onDelete('cascade'); // ON DELETE CASCADE
    //         $table->timestamps(); // created_at e updated_at TIMESTAMP NULL
    //     });
    // }

    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['revenue', 'expense']);
            $table->date('date');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
