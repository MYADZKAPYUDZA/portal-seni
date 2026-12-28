<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artwork_exhibition', function (Blueprint $table) {
            $table->foreignId('artwork_id')->constrained('artworks')->cascadeOnDelete();
            $table->foreignId('exhibition_id')->constrained('exhibitions')->cascadeOnDelete();

            $table->primary(['artwork_id', 'exhibition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artwork_exhibition');
    }
};
