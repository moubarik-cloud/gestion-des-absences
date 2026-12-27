<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('department_id')
                ->nullable()
                ->after('poste')
                ->constrained('departments')
                ->nullOnDelete();
            $table->unsignedSmallInteger('solde_conges_annuel')
                ->default(25)
                ->after('date_embauche');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['department_id', 'solde_conges_annuel']);
        });
    }
};
