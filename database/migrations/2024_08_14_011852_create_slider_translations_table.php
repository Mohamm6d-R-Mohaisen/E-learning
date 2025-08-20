<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('slider_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slider_id')->constrained('sliders','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['slider_id', 'locale']);
            $table->string('first_text');
            $table->string('second_text')->nullable();
            $table->timestamps();
        });
    }
};
