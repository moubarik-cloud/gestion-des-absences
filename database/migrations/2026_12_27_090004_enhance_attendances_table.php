<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('statut', 20)->default('present')->change();
            $table->time('heure_arrivee')->nullable()->after('statut');
            $table->time('heure_depart')->nullable()->after('heure_arrivee');
            $table->string('note', 255)->nullable()->after('heure_depart');
        });
    }

    public function down(): void
    {
        DB::table('attendances')->where('statut', 'retard')->update(['statut' => 'present']);
        DB::table('attendances')->where('statut', 'en_conge')->update(['statut' => 'absent']);

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['heure_arrivee', 'heure_depart', 'note']);
            $table->enum('statut', ['present', 'absent'])->change();
        });
    }
};
