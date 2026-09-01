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
        
    Schema::create('assets', function (Blueprint $table) {
        $table->id('aset_id');
        $table->string('code')->unique();
        $table->string('name');
        $table->integer('quantity');
        $table->enum('status', ['Good', 'Damaged', 'Lost'])->default('Good');
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
