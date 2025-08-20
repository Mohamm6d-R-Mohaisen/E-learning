<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('course_subscription_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_subscription_id')->constrained('course_subscriptions','id')->onDelete('cascade')->name('subs_f_id');
            $table->unique(['course_subscription_id', 'locale'],'subs_f_id_locale_unq');
            $table->string('locale')->index();
            $table->longText('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('course_subscription_translations');
    }
};
