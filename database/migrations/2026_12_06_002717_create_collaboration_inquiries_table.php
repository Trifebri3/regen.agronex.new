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
        Schema::create('collaboration_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('organization', 160)->nullable();
            $table->string('email', 160);
            $table->string('phone', 40)->nullable();
            $table->string('segment', 80);
            $table->string('interest_area', 120)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collaboration_inquiries');
    }
};
