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
        Schema::create('m_patients', function (Blueprint $table) {
            $table->increments('id_patient');
            $table->string('nik', 32);
            $table->string('medical_record_number', 6)->unique();
            $table->string('name', 32);
            $table->unsignedInteger('fk_id_gender');
            $table->date('birth_date'); 
            $table->string('phone', 16)->unique();
            $table->text('address');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_patients');
    }
};