<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('guest_question_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_question_id')->constrained('guest_questions','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['guest_question_id', 'locale']);
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });
    }
};
