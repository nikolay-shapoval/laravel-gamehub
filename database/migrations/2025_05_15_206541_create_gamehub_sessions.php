<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamehubSessions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gamehub_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->bigInteger('gamehub_operator_id')->index();
            $table->string('gamehub_session_id')->index();
            $table->bigInteger('game_session_id')->index();
            $table->bigInteger('user_id')->index();
            $table->string('currency');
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
        Schema::dropIfExists('gamehub_sessions');
    }
}
