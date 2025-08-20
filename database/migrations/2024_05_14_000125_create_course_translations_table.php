<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('course_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['course_id', 'locale']);
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->text('course_result_desc')->nullable();
            $table->timestamps();
        });
    }
};
