<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('removed_principals', function (Blueprint $table) {
            $table->id();
            $table->string('principal_name');
            $table->string('principal_id');
            $table->string('college_name');
            $table->string('college_id');
            $table->string('email');
            $table->string('phone');
            $table->string('reason');
            $table->enum('type', ['rejected', 'removed']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('removed_principals');
    }
};
