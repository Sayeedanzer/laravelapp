<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('lead_count_history_day_wises')) {

            Schema::create('lead_count_history_day_wises', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('admin_id');
                $table->date('date'); // for storing which day this data is for

                $table->json('day_wise_data'); // this is where the magic goes

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lead_count_history_day_wises');
    }
};
