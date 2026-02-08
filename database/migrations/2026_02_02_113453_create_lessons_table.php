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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['video', 'quiz', 'document'])->default('video');
            $table->text('content')->nullable(); // For text/html content
            $table->string('video_path')->nullable(); // Original MP4
            $table->string('hls_path')->nullable(); // HLS Playlist .m3u8
            $table->integer('duration')->default(0); // In seconds
            $table->boolean('is_preview')->default(false);
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
