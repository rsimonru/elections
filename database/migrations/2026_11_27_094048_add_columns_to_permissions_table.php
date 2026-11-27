<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->string('class', 45)->after('guard_name');
            $table->string('model', 255)->after('class');
            $table->foreignId('model_id')->after('model');
            $table->smallInteger('level')->after('model_id');
            $table->json('data')->after('level')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('class', 'model', 'model_id', 'level', 'data');
        });
    }
}
