<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devotions', function (Blueprint $table) {
            $table->id();
            $table->string('devotion_title');
            $table->date('sat_on')->nullable();
            $table->string('reading_ref');
            $table->boolean('wrote_prayer')->default(false);
            $table->unsignedInteger('minutes')->default(0);
            $table->string('season_tone');
            $table->text('prayer_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devotions');
    }
};
