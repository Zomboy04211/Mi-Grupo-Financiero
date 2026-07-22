<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aporte_grupal', function (Blueprint $table) {
            $table->increments('id_aporte');
            $table->integer('id_grupo');
            $table->bigInteger('documento');
            $table->decimal('monto', 12, 2);
            $table->date('fecha')->nullable();

            $table->foreign('id_grupo')->references('id_grupo')->on('grupo')->onDelete('cascade');
            // existing users table is `usuario` (lowercase)
            $table->foreign('documento')->references('documento')->on('usuario')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('aporte_grupal');
    }
};