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
        Schema::create('koniug_infs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('koniugacja_id');
            $table->foreign('koniugacja_id')->references('id')->on('koniugacjas')->onDelete('cascade');
            $table->unsignedBigInteger('czas_id');
            $table->foreign('czas_id')->references('id')->on('czas')->onDelete('cascade');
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
        Schema::dropIfExists('koniug_infs');
    }
};
