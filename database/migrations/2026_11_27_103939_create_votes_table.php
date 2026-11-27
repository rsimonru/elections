<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id');
            $table->foreignId('party_id')->nullable();
            $table->foreignId('table_id');
            $table->boolean('vote_municipality')->default(0);
            $table->boolean('vote_comunity')->default(0);
            $table->boolean('vote_nation')->default(0);
            $table->boolean('vote_senate')->default(0);
            $table->boolean('vote_european')->default(0);
            $table->boolean('vote_null')->default(0);
            $table->boolean('vote_blank')->default(0);
            $table->timestamps();

            $table->foreign('election_id')
                ->references('id')
                ->on('elections');
            $table->foreign('party_id')
                ->references('id')
                ->on('politic_parties');
            $table->foreign('table_id')
                ->references('id')
                ->on('tables');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('votes');
    }
}
