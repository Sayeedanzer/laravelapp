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
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();  // Auto-incrementing primary key
            $table->unsignedBigInteger('staff_id');  // Staff member who performed the follow-up
            $table->unsignedBigInteger('lead_id');  // Staff member who performed the follow-up
            $table->string('name');  // Name of the person (could be customer or lead name)
            $table->date('date');  // Date of follow-up
            $table->string('time');  // Time of follow-up
            $table->unsignedBigInteger('type_of_follow_up');  // Type of follow-up (FK to follow_up_types)
            $table->string('status')->default('open');  // Status of the follow-up (e.g., completed, pending, etc.)
            $table->text('remarks')->nullable();  // Remarks/notes about the follow-up
            $table->timestamps();
            $table->foreign('type_of_follow_up')->references('id')->on('follow_up_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('follow_ups');
    }
};
