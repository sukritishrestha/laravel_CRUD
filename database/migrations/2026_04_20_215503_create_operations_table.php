<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
           $table->id();
    $table->string('ot_room');
    $table->string('patient_name');
    $table->string('procedure');
    $table->string('ot_type');
    $table->string('ot_status');
    $table->string('lead_surgeon')->nullable();
    $table->string('consultant')->nullable();
    $table->dateTime('start_time')->nullable();
    $table->dateTime('end_time')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
    });
    }


    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
