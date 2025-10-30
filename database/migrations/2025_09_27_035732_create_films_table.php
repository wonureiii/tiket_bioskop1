<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studio_id')->nullable()->constrained('studios')->nullOnDelete();
            $table->string('judul');
            $table->string('genre')->nullable();
            $table->integer('durasi')->nullable(); // menit
            $table->string('rating_usia')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('poster')->nullable();
            $table->enum('status', ['coming_soon','playing','finished'])->default('coming_soon');
            $table->date('tanggal_mulai')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('films');
    }
};
