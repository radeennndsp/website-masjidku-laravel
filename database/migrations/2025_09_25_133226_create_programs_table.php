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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->enum('category', ['pendidikan', 'sosial', 'dakwah', 'layanan', 'keagamaan']);
            $table->enum('type', ['tpa', 'tpq', 'tahfidz', 'kajian_rutin', 'bantuan_sosial', 'layanan_nikah', 'layanan_jenazah']);
            $table->json('schedule')->nullable();
            $table->string('coordinator')->nullable();
            $table->string('contact')->nullable();
            $table->integer('capacity')->nullable();
            $table->integer('current_participants')->default(0);
            $table->decimal('fee', 10, 2)->nullable();
            $table->boolean('is_free')->default(true);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('requires_registration')->default(false);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('image_path')->nullable();
            $table->text('requirements')->nullable();
            $table->json('benefits')->nullable();
            $table->timestamps();

            $table->index(['category', 'is_active']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
