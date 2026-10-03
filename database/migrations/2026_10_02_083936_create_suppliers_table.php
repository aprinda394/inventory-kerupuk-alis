<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50)
                ->unique()
                ->comment('Kode supplier');

            $table->string('name', 150)
                ->comment('Nama supplier');

            $table->string('email', 150)
                ->nullable()
                ->comment('Email supplier');

            $table->string('phone', 30)
                ->nullable()
                ->comment('Nomor telepon supplier');

            $table->text('address')
                ->nullable()
                ->comment('Alamat supplier');

            $table->boolean('is_active')
                ->default(true)
                ->comment('Status supplier aktif');

            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};