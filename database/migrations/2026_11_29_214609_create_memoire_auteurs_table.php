<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoire_auteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoire_id')->constrained('memoires')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('confirme_le')->nullable();
            $table->timestamps();

            $table->unique(['memoire_id', 'user_id']);
            $table->index(['user_id', 'confirme_le']);
        });

        // Reprise des mémoires déjà présents en base (déposant confirmé dès la création)
        $memoires = DB::table('memoires')->select('id', 'etudiant_id', 'created_at', 'updated_at')->get();
        foreach ($memoires as $memoire) {
            DB::table('memoire_auteurs')->insert([
                'memoire_id' => $memoire->id,
                'user_id' => $memoire->etudiant_id,
                'confirme_le' => $memoire->created_at ?? now(),
                'created_at' => $memoire->created_at ?? now(),
                'updated_at' => $memoire->updated_at ?? now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('memoire_auteurs');
    }
};