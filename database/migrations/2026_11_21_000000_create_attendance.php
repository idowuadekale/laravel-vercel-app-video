<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up()
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('checkin_token', 24)->nullable()->unique()->after('slug');
            $table->boolean('checkin_open')->default(false)->after('checkin_token');
        });

        // every existing program gets its own check-in link
        DB::table('programs')->whereNull('checkin_token')->orderBy('id')->each(function ($program) {
            DB::table('programs')->where('id', $program->id)->update(['checkin_token' => Str::random(12)]);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('name_key', 120);          // lower-case, single-spaced name used to match check-outs and avoid duplicates
            $table->string('department', 120)->nullable();
            $table->string('level', 30)->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->timestamps();

            $table->unique(['program_id', 'name_key']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
        Schema::table('programs', function (Blueprint $table) {
            $table->dropUnique(['checkin_token']);
            $table->dropColumn(['checkin_token', 'checkin_open']);
        });
    }
};
