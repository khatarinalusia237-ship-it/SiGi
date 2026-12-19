<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_records', function (Blueprint $table) {
            $table->id();
            $table->string('anonymous_id')->unique();
            $table->string('profile_code')->nullable();
            $table->string('profile_label')->nullable();
            $table->decimal('process_seconds', 5, 2)->default(1);
            $table->unsignedTinyInteger('plaque')->default(0);
            $table->unsignedTinyInteger('debris')->default(0);
            $table->unsignedTinyInteger('gingiva')->default(0);
            $table->string('quality')->default('Jelas');
            $table->string('status')->default('Validasi Lolos');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_records');
    }
};
