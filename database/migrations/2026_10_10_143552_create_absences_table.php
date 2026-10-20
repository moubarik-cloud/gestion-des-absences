<?php

use App\Models\employee;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->cascadeOnDelete();
         $table->date('date_debut');
         $table->date('date_fin');
         $table->string('motif');
         $table->text('description')->nullable();
         $table->string('statut')->default('en_attente');
         $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
