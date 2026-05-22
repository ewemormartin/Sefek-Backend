<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berlesek', function (Blueprint $table) {
            $table->id();
            $table->integer('uid');
            $table->integer('chefId');
            $table->dateTime('startDate');
            $table->dateTime('endDate');
            $table->integer('dailyRate');
            $table->integer('baseFee');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berlesek');
    }
};
