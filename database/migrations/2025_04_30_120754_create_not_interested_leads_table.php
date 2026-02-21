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
        Schema::create('not_interested_leads', function (Blueprint $table) {
            $table->id();
            $table->string('number');
            $table->unsignedBigInteger('staff_id')->nullable();
            $table->date('date_added')->nullable();
            $table->string('call_status')->nullable();
            $table->string('called_status')->nullable();
            $table->string('name')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->text('remarks')->nullable();
            $table->text('call_back_remarks')->nullable();
            $table->text('not_interested_remarks')->nullable();
            $table->string('deal_status')->nullable();
            $table->decimal('deal_amount', 10, 2)->nullable();
            $table->integer('total_calls')->default(0);
            $table->dateTime('last_called_date')->nullable();
            $table->unsignedBigInteger('lead_stage_id')->nullable();
            $table->date('deal_closure_date')->nullable();
            $table->integer('call_duration')->nullable();
            $table->text('latest_update')->nullable();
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
        Schema::dropIfExists('not_interested_leads');
    }
};
