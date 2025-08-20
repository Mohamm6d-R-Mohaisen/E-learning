<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_way_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_way_id')->constrained('payment_ways','id')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['payment_way_id', 'locale']);
            $table->string('name');
            $table->text('description');
            $table->timestamps();
        });
    }
};
