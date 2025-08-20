<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('introduction_video')->nullable();
            $table->string('slug');
            $table->double('duration');
            // $table->integer('price')->nullable();
            $table->foreignId('instructor_id')->constrained('instructors','id')->onDelete('cascade');
            $table->string('language')->default('ar');
            $table->tinyInteger('has_certificate')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->foreignId('category_id')->constrained('categories','id')->onDelete('cascade');
            $table->timestamps();
        });
    }
};
