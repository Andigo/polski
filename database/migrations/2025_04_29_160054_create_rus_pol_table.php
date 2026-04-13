<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rus_pol', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('rus_word_id');
            $table->foreign('rus_word_id')->references('id')->on('rus_words')->onDelete('cascade');
            $table->unsignedBigInteger('pol_word_id');
            $table->foreign('pol_word_id')->references('id')->on('pol_words')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rus_pol');
    }
};
