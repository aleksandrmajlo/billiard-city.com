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
        Schema::create('price_sections', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->default('Ціни'); // <h2>...</h2>
            $table->json('items')->nullable();          // карточки (Repeater)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_sections');
    }
};
