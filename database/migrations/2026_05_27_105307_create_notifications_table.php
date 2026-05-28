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
        Schema::create('notifications', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('booking_id')
                  ->nullable();

            $table->enum('notification_type',
            ['sms','email']);

            $table->string('recipient');

            $table->string('subject')
                  ->nullable();

            $table->text('message');

            $table->enum('status',
            ['pending','sent','failed'])
            ->default('pending');

            $table->dateTime('sent_at')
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
        Schema::dropIfExists('notifications');
    }
};
