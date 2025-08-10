<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamehubOperators extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gamehub_operators', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->bigInteger('domain_id')->index();
            $table->string('environment');
            $table->binary('secret_key');
            $table->binary('salt');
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
        Schema::dropIfExists('gamehub_operators');
    }
}
