<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('principal_requests', function (Blueprint $table) {
            $table->id();

            $table->string('principal_name');
            $table->string('principal_id')->unique();
            $table->string('college_name');
            $table->string('college_id');
            $table->string('location');
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->string('password');

            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('principal_requests');
    }
};
