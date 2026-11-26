<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Backing table for CACHE_DRIVER=database. Needed in production so rate limiting (login, contact, subscribe)
// works across Vercel's short-lived instances.
return new class extends Migration {
    public function up()
    {
        if (! Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->unique();
                $table->mediumText('value');
                $table->integer('expiration');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('cache');
    }
};
