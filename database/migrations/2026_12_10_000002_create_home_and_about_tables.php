<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('lightbox_caption')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('image_path');
            $table->string('lightbox_image_path')->nullable();
            $table->unsignedTinyInteger('grid_slot')->default(3);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('about_spreads', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->string('image_position')->default('left');
            $table->json('paragraphs');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('about_pillars', function (Blueprint $table) {
            $table->id();
            $table->string('number_label', 16)->default('01');
            $table->string('title');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pillars');
        Schema::dropIfExists('about_spreads');
        Schema::dropIfExists('gallery_items');
    }
};

