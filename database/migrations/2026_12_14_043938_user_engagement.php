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
            Schema::create('likes' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->unique(['user_id' , 'article_id']);
                $table->timestamps();
            });

            Schema::create('saves' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->unique(['user_id' , 'article_id']);
                $table->timestamps();
            });

            Schema::create('comments' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->string('body_comment' , 300);
                $table->timestamps();
            });

    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
        Schema::dropIfExists('saves');
        Schema::dropIfExists('comments');
    }
};
