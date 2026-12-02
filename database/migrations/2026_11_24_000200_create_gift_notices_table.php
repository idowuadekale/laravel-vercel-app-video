<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('gift_notices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->nullable();            // empty = anonymous
            $table->unsignedBigInteger('amount')->nullable();   // whole naira, as typed by the giver
            $table->string('phone', 30)->nullable();            // WhatsApp, only to say thank you
            $table->string('receipt', 500)->nullable();         // Cloudinary url of the transfer screenshot
            $table->timestamp('confirmed_at')->nullable();
            $table->unsignedBigInteger('confirmed_by')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gift_notices');
    }
};
