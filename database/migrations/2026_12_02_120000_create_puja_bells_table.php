<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('puja_bells', function (Blueprint $table) {
            $table->id();
            $table->string('puja_name');
            $table->dateTime('next_on')->nullable();
            $table->string('deity');
            $table->string('lamp_person');
            $table->boolean('weekly')->default(false);
            $table->string('home_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puja_bells');
    }
};
