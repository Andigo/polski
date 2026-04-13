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
        Schema::create('speechparts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('rus');
            $table->string('pol');
            $table->string('rus_question');
            $table->string('pol_question');
            $table->string('slug');
            $table->text('note')->nullable();
            $table->string('color')->unique();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('speechparts');
    }
};
