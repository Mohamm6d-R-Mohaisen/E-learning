<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payment_invoice_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders','id')->onDelete('cascade');
            $table->foreignId('student_course_id')->constrained('student_courses','id')->onDelete('cascade');
            $table->string('image');
            $table->timestamps();
        });
    }
};
