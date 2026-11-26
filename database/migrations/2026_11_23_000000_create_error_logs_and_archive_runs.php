<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Real errors (not 404s) so the developer can see problems without opening Vercel logs.
        Schema::create('error_logs', function (Blueprint $table) {
            $table->id();
            $table->string('fingerprint', 32)->unique();     // same error = same row, with a counter
            $table->string('class');
            $table->string('message', 600);
            $table->string('file')->nullable();
            $table->unsignedInteger('line')->nullable();
            $table->string('method', 10)->nullable();
            $table->string('url', 500)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 250)->nullable();
            $table->text('trace')->nullable();
            $table->unsignedInteger('occurrences')->default(1);
            $table->timestamp('last_seen_at')->nullable()->index();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        // One row per file sent to the backup destination (Google Drive / Cloudinary).
        Schema::create('archive_runs', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 12);                      // archive | snapshot
            $table->string('table_name', 60)->nullable();
            $table->unsignedInteger('rows')->default(0);
            $table->unsignedBigInteger('bytes')->default(0);
            $table->string('destination', 20)->nullable();   // drive | cloudinary
            $table->string('remote_name')->nullable();
            $table->string('remote_id')->nullable();
            $table->string('status', 10);                    // ok | failed
            $table->string('error', 300)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('archive_runs');
        Schema::dropIfExists('error_logs');
    }
};
