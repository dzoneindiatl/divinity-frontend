<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
        {
            Schema::create('contact_users', function (Blueprint $table) {
                $table->id();

                $table->string('name', 255);
                $table->string('subject', 255);
                $table->string('mobile_number', 20); 
                $table->string('email', 255);        // matches validation
                $table->text('message');

                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('contact_users');
        }
};
