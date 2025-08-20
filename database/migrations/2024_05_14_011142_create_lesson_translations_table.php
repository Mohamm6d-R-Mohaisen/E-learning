<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lesson_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['lesson_id', 'locale']);
            $table->string('name');
            // $table->text('description');
            $table->timestamps();
        });
    }
};
