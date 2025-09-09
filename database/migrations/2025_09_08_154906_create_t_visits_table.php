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
        Schema::create('t_visits', function (Blueprint $table) {
            $table->increments('id_visit'); // Primary Key
            $table->unsignedInteger('fk_id_patient'); // Foreign Key ke m_patients
            $table->unsignedInteger('fk_id_room'); // Foreign Key ke m_rooms 
            $table->unsignedInteger('fk_id_exit_status')->nullable(); // Bisa null jika pasien belum keluar
            $table->unsignedInteger('fk_id_employee');  
            $table->dateTime('visit_date');
            $table->text('complaint');
            $table->string('registration_number', 32);
            $table->dateTime('exit_date')->nullable(); // Bisa null jika pasien belum keluar
            $table->timestamps();

          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_visits');
    }
};