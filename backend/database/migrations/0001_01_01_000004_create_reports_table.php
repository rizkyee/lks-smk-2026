<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('category_id')->constrained('categories');
            $table->string('title', 150);
            $table->string('location', 150);
            $table->string('reporter_name', 100);
            $table->text('description');
            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH']);
            $table->enum('status', ['MENUNGGU', 'DIPROSES', 'SELESAI'])->default('MENUNGGU');
            $table->date('report_date');
            $table->text('resolution_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
