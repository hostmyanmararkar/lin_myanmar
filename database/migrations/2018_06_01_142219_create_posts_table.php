<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('post_owner');
            $table->integer('views')->default(0);
            $table->string('contract_type');
            $table->string('title');
            $table->string('type');
            $table->double('price');
            $table->integer('bedroom')->default(0);
            $table->integer('bathroom')->default(0);
            $table->string('region');
            $table->string('township');
            $table->text('phone');
            $table->text('imgs')->nullable();
            $table->string('specialPost');
            $table->integer('soldout_post')->default(0);
            $table->mediumText('description');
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
        Schema::dropIfExists('posts');
    }
}
