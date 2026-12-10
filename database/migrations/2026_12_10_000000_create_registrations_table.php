<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('id_type');
            $table->string('id_number');
            $table->string('phone')->nullable();
            $table->string('phone_alt')->nullable();
            $table->string('affiliator_name')->nullable();
            $table->string('apartment');
            $table->string('tower');
            $table->string('floor');
            $table->string('unit');
            $table->string('package');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
