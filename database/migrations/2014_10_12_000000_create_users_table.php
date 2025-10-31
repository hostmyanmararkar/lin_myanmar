<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->string('email');
            $table->text('phone');
            $table->integer('is_admin')->default(0);
            $table->longtext('password');
            // $table->text('real_password');
            $table->text('address');
            $table->text('img');
            $table->integer('credit_points')->default(0);
            $table->integer('free_post')->default(20);
            $table->integer('total_posts')->default(0);
            $table->integer('soldout_post')->default(0);
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
