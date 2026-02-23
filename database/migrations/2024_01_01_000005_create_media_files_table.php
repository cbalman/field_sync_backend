<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('local_uuid');
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->string('field_id');
            $table->string('path');
            $table->string('url');
            $table->string('type')->default('photo'); // photo | signature
            $table->integer('file_size_bytes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
