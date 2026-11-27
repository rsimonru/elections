<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVotersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id');
            $table->foreignId('table_id')->nullable();
            $table->integer('orden', false, true);
            $table->string('name', 75);
            $table->date('birthdate');
            $table->string('address', 75);
            $table->boolean('vote')->default(0);
            $table->datetime('vote_date')->nullable();
            $table->boolean('vote_municipality')->default(0);
            $table->boolean('vote_comunity')->default(0);
            $table->boolean('vote_nation')->default(0);
            $table->boolean('vote_senate')->default(0);
            $table->boolean('vote_european')->default(0);
            $table->timestamps();

            $table->foreign('election_id')
                ->references('id')
                ->on('elections');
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
        Schema::dropIfExists('voters');
    }
}
