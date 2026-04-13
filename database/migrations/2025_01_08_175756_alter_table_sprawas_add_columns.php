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
        Schema::table('sprawas', function (Blueprint $table) {
            $table->string('title');
            $table->string('name');
            $table->string('slug')->unique();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sprawas', function (Blueprint $table) {
            $table->dropColumn('title');
            $table->dropColumn('name');
            $table->dropColumn('slug');
        });
    }
};
