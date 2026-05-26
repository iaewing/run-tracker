<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            $table->string('source')->default('manual')->after('user_id');
            $table->string('external_id')->nullable()->after('source');
            $table->json('metadata')->nullable()->after('notes');

            $table->unique(['user_id', 'source', 'external_id']);
            $table->index(['user_id', 'source', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'source', 'external_id']);
            $table->dropIndex(['user_id', 'source', 'start_time']);
            $table->dropColumn(['source', 'external_id', 'metadata']);
        });
    }
};
