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
    Schema::create('prices', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->decimal('price', 10, 2);        // main price
        $table->decimal('old_price', 10, 2)->nullable(); // old price
        $table->text('points');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('prices');
}

};
