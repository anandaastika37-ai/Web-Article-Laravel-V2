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
            Schema::create('like' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->unique(['user_id' , 'article_id']);
            });

            Schema::create('save' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->unique(['user_id' , 'article_id']);
            });

            Schema::create('comment' , function(Blueprint $table){
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('article_id')->constrained()->cascadeOnDelete();
                $table->string('body_comment');
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
