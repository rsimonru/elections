<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectionsPoliticPartiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('elections_politic_parties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id');
            $table->foreignId('party_id')->nullable();
            $table->timestamps();

            $table->foreign('election_id')
                ->references('id')
                ->on('elections');
            $table->foreign('party_id')
                ->references('id')
                ->on('politic_parties');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('elections_politic_parties');
    }
}
