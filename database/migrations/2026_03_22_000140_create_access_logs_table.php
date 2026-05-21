<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('security_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('check_in');
            $table->timestamp('check_out')->nullable();
            $table->timestamps();

            $table->unique('visit_id');
            $table->index(['security_id', 'check_in']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
