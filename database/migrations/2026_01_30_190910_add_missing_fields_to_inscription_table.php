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
        Schema::table('inscription', function (Blueprint $table) {

            if (!Schema::hasColumn('inscription', 'niveau_etude')) {
                $table->string('niveau_etude')->nullable()->after('telephone');
            }

            if (!Schema::hasColumn('inscription', 'ville')) {
                $table->string('ville')->nullable()->after('niveau_etude');
            }

            if (!Schema::hasColumn('inscription', 'genre')) {
                $table->string('genre')->nullable()->after('ville');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inscription', function (Blueprint $table) {
            //
                $table->dropColumn(['niveau_etude', 'ville', 'genre']);
        });
    }
};
