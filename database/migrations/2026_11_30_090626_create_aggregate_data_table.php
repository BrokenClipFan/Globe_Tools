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
        Schema::create('aggregate_data', function (Blueprint $table) {
            $table->id();

            $table->string('provider');
            $table->date('aggregate_date')->index();
            $table->integer('sample_count');
            $table->string('technology');
            $table->decimal('consistency', 2);
            $table->decimal('good_sample', 2);
            $table->decimal('bad_sample', 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aggregate_data');
    }
};
