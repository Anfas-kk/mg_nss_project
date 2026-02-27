<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('principals', function (Blueprint $table) {
            $table->id();
            $table->string('principal_name');
            $table->string('principal_id')->unique();
            $table->string('college_name');
            $table->string('college_id');
            $table->string('location');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('principals');
    }
};
