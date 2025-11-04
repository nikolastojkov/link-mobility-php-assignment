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
        Schema::create('solved_grids', function (Blueprint $table) {
            $table->id();
        
            $table->unsignedInteger('grid_size');
            $table->text('raw_input');
            $table->unsignedInteger('visible_rows')->nullable();
            $table->float('execution_time_ms')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solved_grids');
    }
};
