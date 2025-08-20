<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('video')->nullable();
            $table->foreignId('course_id')->constrained('courses','id')->onDelete('cascade');
            $table->integer('chapter')->default(1);
            $table->integer('position')->nullable();
            $table->tinyInteger('is_free')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }
};
