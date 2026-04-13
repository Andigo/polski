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
        Schema::create('pol_words', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name')->unique();            
            $table->unsignedBigInteger('speechpart_id');
            $table->foreign('speechpart_id')->references('id')->on('speechparts')->onDelete('cascade');
            $table->text('sound')->nullable();
            $table->text('note')->nullable();
            $table->string('transscript')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pol_words');
    }
};
