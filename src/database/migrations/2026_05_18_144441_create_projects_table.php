<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary');
            $table->longText('description')->nullable();

            $table->json('tech_stack')->nullable();

            $table->string('status')->default('planned');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->string('image_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('repository_url')->nullable();

            $table->date('started_at')->nullable();
            $table->date('finished_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};