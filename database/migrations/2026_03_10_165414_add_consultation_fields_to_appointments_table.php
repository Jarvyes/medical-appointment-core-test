<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->string('prescription_medication')->nullable();
            $table->string('prescription_dose')->nullable();
            $table->string('prescription_duration')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'diagnosis', 
                'treatment', 
                'prescription_medication', 
                'prescription_dose', 
                'prescription_duration'
            ]);
        });
    }
};