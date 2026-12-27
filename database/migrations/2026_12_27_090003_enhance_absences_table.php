<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->foreignId('absence_type_id')
                ->nullable()
                ->after('employee_id')
                ->constrained('absence_types')
                ->nullOnDelete();
            $table->string('justificatif_path')->nullable()->after('description');
            $table->string('justificatif_nom')->nullable()->after('justificatif_path');
            $table->text('motif_refus')->nullable()->after('statut');
            $table->foreignId('validated_by')
                ->nullable()
                ->after('motif_refus')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('validated_at')->nullable()->after('validated_by');
        });
    }

    public function down(): void
    {
        Schema::table('absences', function (Blueprint $table) {
            $table->dropForeign(['absence_type_id']);
            $table->dropForeign(['validated_by']);
            $table->dropColumn([
                'absence_type_id',
                'justificatif_path',
                'justificatif_nom',
                'motif_refus',
                'validated_by',
                'validated_at',
            ]);
        });
    }
};
