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
        if (!Schema::hasTable('lead_counts_histories')) {

            Schema::create('lead_counts_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('staff_id')->nullable(); // person who added the leads
                $table->unsignedBigInteger('admin_id')->nullable(); // their overlord
                $table->integer('total_added')->default(0);
                $table->integer('interested')->default(0);
                $table->integer('not_interested')->default(0);
                $table->integer('pending')->default(0);
                $table->integer('call_back')->default(0);
                $table->integer('in_correct')->default(0);
                $table->integer('not_lifting')->default(0);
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
        Schema::dropIfExists('lead_counts_histories');
    }
};
