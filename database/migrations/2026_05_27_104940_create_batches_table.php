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
        Schema::create('batches', function (Blueprint $table) {

            $table->id();

            $table->foreignId('institute_id');

            $table->foreignId('training_program_id');

            $table->string('batch_name')->nullable();

            $table->dateTime('batch_start_date');

            $table->dateTime('batch_end_date');

            $table->integer('total_capacity');

            $table->integer('reserve_quota_percent')
                  ->default(25);

            $table->integer('reserve_slots');

            $table->integer('normal_slots');

            $table->integer('booked_reserve_slots')
                  ->default(0);

            $table->integer('booked_normal_slots')
                  ->default(0);

            $table->dateTime('normal_booking_close');

            $table->dateTime('reserve_booking_close');

            $table->enum('status',['open','closed'])
                  ->default('open');

            $table->unsignedBigInteger('created_by')
                  ->nullable();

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
        Schema::dropIfExists('batches');
    }
};
