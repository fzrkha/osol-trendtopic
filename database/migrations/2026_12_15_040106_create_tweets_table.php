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
        Schema::create('tweets', function (Blueprint $table) {
            $table->text('text');
            $table->text('text_preprocessing')->nullable();
            $table->dateTime('tanggal');
            // $table->text('bigram')->nullable();
            // $table->text('trigram')->nullable();
            $table->integer('timeslot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tweets');
    }
};
