<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

// The WhatsApp feature was removed. This drops its two tables if they still exist
// (local or production). Safe to run on a database that never had them.
return new class extends Migration {
    public function up()
    {
        Schema::dropIfExists('wa_messages');
        Schema::dropIfExists('wa_subscribers');
    }

    public function down()
    {
        // Intentionally empty: the feature no longer exists.
    }
};
