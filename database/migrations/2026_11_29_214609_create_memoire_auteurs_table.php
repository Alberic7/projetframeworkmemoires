<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoire_auteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoire_id')->constrained('memoires')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('confirme_le')->nullable();
            $table->timestamps();

            $table->unique(['memoire_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoire_auteurs');
    }
};
