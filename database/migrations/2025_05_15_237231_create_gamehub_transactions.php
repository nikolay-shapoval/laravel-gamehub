<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamehubTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gamehub_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->bigInteger('domain_id')->index();
            $table->bigInteger('user_id')->index();
            $table->bigInteger('player_id')->index();
            $table->bigInteger('game_session_id')->index();
            $table->string('action')->index();
            $table->decimal('balance', 32, 8);
            $table->decimal('amount', 16, 8);
            $table->string('transaction_id')->index();
            $table->string('currency')->nullable()->index();
            $table->string('extra')->nullable()->index();
            $table->string('round_id')->nullable()->index();
            $table->string('game_id')->nullable()->index();
            $table->string('ext_round_id')->nullable()->index();
            $table->string('ext_round_finished')->nullable()->index();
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
        Schema::dropIfExists('gamehub_transactions');
    }
}
