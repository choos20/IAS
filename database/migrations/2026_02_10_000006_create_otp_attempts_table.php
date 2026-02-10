<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('otp_attempts', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->integer('attempts')->default(0);
            $table->timestamp('last_attempt')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_attempts');
    }
};
