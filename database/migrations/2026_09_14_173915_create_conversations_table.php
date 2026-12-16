<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('skill_request_id')
                ->nullable()
                ->constrained('skill_requests')
                ->nullOnDelete();

            $table->foreignId('user_one_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('user_two_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'skill_request_id',
                'user_one_id',
                'user_two_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};