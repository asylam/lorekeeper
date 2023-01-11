<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddViewLimitsToDialogues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dialogues', function (Blueprint $table) {
            //
            $table->integer('view_limit')->default(0); // 0 = unlimited
        });

        Schema::create('user_dialogues', function (Blueprint $table) {
            //
            $table->increments('id');
            $table->timestamps();

            $table->integer('user_id')->unsigned();
            $table->integer('dialogue_id')->unsigned();

            $table->integer('view_count')->unsigned()->default(0);
            $table->boolean('completed')->default(false); // if the dialogue has been completed by the user so we dont redistribute objects
        });

        // add dialogue rewards / limits / requirements
        Schema::create('dialogue_objects', function (Blueprint $table) {
            //
            $table->integer('dialogue_id')->unsigned();

            $table->string('type')->default('reward'); // reward, limit, requirement
            $table->string('object_type'); // item, currency... etc
            $table->integer('object_id')->unsigned();
            $table->integer('quantity')->unsigned();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dialogues', function (Blueprint $table) {
            //
            $table->dropColumn('view_limit');
        });

        Schema::dropIfExists('user_dialogues');
        Schema::dropIfExists('dialogue_objects');
    }
}
