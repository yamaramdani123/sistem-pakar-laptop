<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnosa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hasil_kerusakan_id')->nullable();
            $table->foreign('hasil_kerusakan_id')->references('id')->on('kerusakan')->onDelete('set null');
            $table->float('nilai_cf')->nullable();
            $table->float('persentase')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnosa');
    }
};
