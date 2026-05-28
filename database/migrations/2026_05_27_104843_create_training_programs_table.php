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
        Schema::create('training_programs', function (Blueprint $table) {

            $table->id();

            $table->string('program_name');

            $table->string('program_code')->nullable();

            $table->integer('duration_days');

            $table->integer('reserve_quota_percent')
                  ->default(25);

            $table->integer('frequency_days')
                  ->nullable();

            $table->tinyInteger('status')
                  ->default(1);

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
        Schema::dropIfExists('training_programs');
    }
};
