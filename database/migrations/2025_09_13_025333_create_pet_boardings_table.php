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
        Schema::create('pet_boardings', function (Blueprint $table) {
            $table->id();
            $table->string('boarding_number')->unique(); // nomor penitipan
            $table->string('photo')->nullable(); // foto hewan
            $table->string('animal_type'); // jenis hewan
            $table->string('animal_name'); // nama hewan
            $table->string('owner_name'); // nama pemilik
            $table->string('owner_phone'); // nomor telpon pemilik
            $table->string('owner_email'); // email pemilik
            $table->dateTime('start_time'); // waktu penitipan
            $table->dateTime('end_time')->nullable(); // waktu pengambilan
            $table->decimal('price', 10, 2)->default(0); // biaya penitipan
            $table->enum('status', ['ongoing', 'completed', 'cancelled'])->default('ongoing'); // status penitipan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_boardings');
    }
};
