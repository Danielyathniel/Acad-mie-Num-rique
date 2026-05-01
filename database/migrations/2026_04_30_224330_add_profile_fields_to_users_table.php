<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('gender')->nullable();
            $table->string('address')->nullable();
            $table->string('level')->nullable(); // 6ème, 5ème, 4ème, 3ème, 2nde, 1ère, Tle
            $table->string('class')->nullable();
            $table->string('series')->nullable(); // A, B, C, D
            $table->string('school')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['birth_date', 'birth_place', 'gender', 'address', 'level', 'class', 'series', 'school']);
        });
    }
};