<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void 
{

    if (Schema::hasTable('scores')) {
        Schema::table('scores', function (Blueprint $table) {
          
            if (!Schema::hasColumn('scores', 'mapel')) {
                $table->string('mapel')->nullable();
            }
        });
    }
}

public function down(): void
{
    if (Schema::hasTable('scores')) {
        Schema::table('scores', function (Blueprint $table) {
            $table->dropColumn('mapel');
        });
    }
}
};
