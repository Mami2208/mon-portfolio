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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title_fr');
        $table->string('title_en');

        $table->text('description_fr');
        $table->text('description_en');

        $table->string('technologies')->nullable(); // ex: Laravel, React, MySQL
        $table->string('github_link')->nullable();
        $table->string('demo_link')->nullable();

        $table->string('image')->nullable(); // image file path
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
