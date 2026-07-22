<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('movimiento_financiero', function (Blueprint $table) {
            if (!Schema::hasColumn('movimiento_financiero', 'concepto')) {
                $table->string('concepto', 150)->nullable()->after('documento');
            }
        });
    }

    public function down()
    {
        Schema::table('movimiento_financiero', function (Blueprint $table) {
            if (Schema::hasColumn('movimiento_financiero', 'concepto')) {
                $table->dropColumn('concepto');
            }
        });
    }
};