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
        Schema::table('student_profiles', function ($table) {
            $table->string('college')->after('roll_number');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('student_profiles', function ($table) {
            $table->dropColumn('college');
        });
    }

};
