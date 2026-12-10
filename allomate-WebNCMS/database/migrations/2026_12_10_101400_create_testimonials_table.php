<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestimonialsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('testimonials')) {
            return;
        }

        Schema::create('testimonials', function (Blueprint $table) {
            $table->increments('id');
            $table->string('author_name')->nullable();
            $table->string('author_description')->nullable();
            $table->text('review_content')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('user_image')->nullable();
            $table->tinyInteger('review_type')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('testimonials');
    }
}
