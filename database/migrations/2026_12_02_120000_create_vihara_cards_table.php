<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vihara_cards', function (Blueprint $table) {
            $table->id();
            $table->string('center_name');
            $table->string('tradition');
            $table->string('city_name');
            $table->date('checked_on')->nullable();
            $table->string('schedule');
            $table->boolean('visited')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vihara_cards');
    }
};
