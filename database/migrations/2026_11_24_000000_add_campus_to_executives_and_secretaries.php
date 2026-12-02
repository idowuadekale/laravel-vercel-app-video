<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        foreach (['executives', 'secretaries'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('campus', 20)->default('Ojo')->after('position')->index();
            });
        }
    }

    public function down()
    {
        foreach (['executives', 'secretaries'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropIndex(['campus']);
                $t->dropColumn('campus');
            });
        }
    }
};
