<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// One row per (newsletter, subscriber): lets a send be done in small batches, resumed after an interruption,
// and guarantees nobody receives the same newsletter twice.
return new class extends Migration {
    public function up()
    {
        Schema::create('newsletter_deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('email_template_id')->index();
            $table->string('email');
            $table->string('status', 10)->default('sent'); // sent | failed
            $table->string('error', 255)->nullable();
            $table->timestamps();

            $table->unique(['email_template_id', 'email']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('newsletter_deliveries');
    }
};
