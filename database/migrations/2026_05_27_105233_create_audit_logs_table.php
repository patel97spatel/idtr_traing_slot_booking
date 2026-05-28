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
        Schema::create('audit_logs', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('user_id')
                  ->nullable();

            $table->string('module_name');

            $table->string('action_type');

            $table->text('action_description')
                  ->nullable();

            $table->string('ip_address')
                  ->nullable();

            $table->timestamp('created_at')
                  ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audit_logs');
    }
};
