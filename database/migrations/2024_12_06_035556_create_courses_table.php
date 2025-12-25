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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable();
            $table->foreignId('instructor_id')->nullable();
            $table->text('course_img')->nullable();
            $table->string('title', 80);
            $table->string('sub_title', 120);
            $table->string('slug', 80)->unique();
            $table->foreignId('price_id');
            // $table->integer('price');
            $table->text('description');
            $table->string('level', 20);
            $table->string('language', 50);
            $table->timestamps();

            // $table->foreign('category_id')
            //       ->references('category_id')
            //       ->on('tbl_kategori')
            //       ->noActionOnDelete()
            //     ->onUpdate('cascade');

            // $table->foreign('instructor_id')
            //     ->references('id')
            //     ->on('users')
            //     ->noActionOnDelete()
            //     ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
