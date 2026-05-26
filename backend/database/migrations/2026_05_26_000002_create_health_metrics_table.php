<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('source')->default('healthkit');
            $table->string('external_id')->nullable();
            $table->string('type');
            $table->decimal('value', 12, 4);
            $table->string('unit', 32);
            $table->timestamp('measured_at');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'source', 'external_id']);
            $table->index(['user_id', 'type', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_metrics');
    }
};
