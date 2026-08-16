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
        Schema::create('todo_shares', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('todo_list_id')
            ->constrained('todo_lists')
            ->cascadeOnDelete();
            $table->foreignUuid('shared_with_id')
            ->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todo_shares');
    }
};
