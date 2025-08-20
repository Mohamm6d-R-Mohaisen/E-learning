<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('university_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained('universities','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['University_id', 'locale']);
            $table->string('name')->nullable();
            $table->timestamps();
        });
    }
};
