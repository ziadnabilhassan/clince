<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_times', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->string('day');           // e.g., "Saturday", "Sunday"
            $table->time('from_time');
            $table->time('to_time');
            $table->boolean('status')->default(true); // open/closed
            $table->timestamps();
        });
    }
};
