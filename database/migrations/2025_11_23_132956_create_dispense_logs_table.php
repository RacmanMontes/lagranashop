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
        Schema::create('dispense_logs', function (Blueprint $table) {
            $table->id();
             $table->foreignId('part_id')->constrained('cellphone_parts')->onDelete('cascade');
            $table->string('buyer_name');
            $table->string('address');
            $table->string('contact');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispense_logs');
    }
};
