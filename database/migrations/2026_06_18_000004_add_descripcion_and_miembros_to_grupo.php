<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('grupo', function (Blueprint $table) {
            if (!Schema::hasColumn('grupo', 'descripcion')) {
                $table->string('descripcion', 255)->nullable()->after('nombre');
            }
            if (!Schema::hasColumn('grupo', 'miembros')) {
                $table->integer('miembros')->default(0)->after('meta');
            }
        });
    }

    public function down()
    {
        Schema::table('grupo', function (Blueprint $table) {
            if (Schema::hasColumn('grupo', 'descripcion')) {
                $table->dropColumn('descripcion');
            }
            if (Schema::hasColumn('grupo', 'miembros')) {
                $table->dropColumn('miembros');
            }
        });
    }
};