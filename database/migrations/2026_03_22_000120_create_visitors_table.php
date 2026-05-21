<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estate_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('phone', 30)->index();
            $table->string('purpose')->nullable();
            $table->timestamps();

            $table->index(['estate_id', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
