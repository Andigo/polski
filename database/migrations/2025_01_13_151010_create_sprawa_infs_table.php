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
        Schema::create('sprawa_infs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sprawa_id');
            $table->foreign('sprawa_id')->references('id')->on('sprawas')->onDelete('cascade');
            $table->unsignedBigInteger('object_id');
            $table->foreign('object_id')->references('id')->on('sprawa_objs')->onDelete('cascade');
            $table->string('title');
            $table->string('table1');
            $table->string('table2');
            $table->string('table3');
            $table->string('table4');
            $table->string('table5');
            $table->string('table6');
            $table->integer('table_type');
            $table->text('note')->nullable();
            $table->text('example')->nullable();
            $table->text('important')->nullable();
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
        Schema::dropIfExists('sprawa_infs');
    }
};
