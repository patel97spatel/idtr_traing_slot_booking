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
        Schema::create('applicant_bookings', function (Blueprint $table) {

            $table->id();

            $table->string('booking_number')->nullable();

            $table->foreignId('batch_id');

            $table->foreignId('institute_id');

            $table->foreignId('training_program_id');

            $table->string('applicant_name');

            $table->string('mobile');

            $table->string('dl_number');

            $table->date('dl_expiry_date');

            $table->enum('quota_type',
            ['normal','reserve']);

            $table->enum('booking_status',
            ['booked','verified','rejected','absent'])
            ->default('booked');

            $table->text('rejection_reason')
                  ->nullable();

            $table->text('qr_code')
                  ->nullable();

            $table->text('pdf_path')
                  ->nullable();

            $table->dateTime('booked_at');

            $table->dateTime('verified_at')
                  ->nullable();

            $table->unsignedBigInteger('verified_by')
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
        Schema::dropIfExists('applicant_bookings');
    }
};
