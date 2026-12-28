<?php

use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;

 

return new class extends Migration {

    public function up(): void

    {

        Schema::create('user_settings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->unsignedTinyInteger('min_support')->default(20);

            $table->unsignedTinyInteger('min_confidence')->default(60);

            $table->string('theme', 10)->default('light');

            $table->timestamps();

        });

    }

    public function down(): void

    {

        Schema::dropIfExists('user_settings');

    }

};