<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLigneOrdonnancesTable extends Migration
{
    public function up()
    {
        Schema::create('ligne_ordonnances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ordonnance_id');
            $table->unsignedBigInteger('medicament_id');
            $table->foreign('ordonnance_id')->references('id')->on('ordonnances');
            $table->foreign('medicament_id')->references('id')->on('medicaments');
            $table->string('dosage');
            $table->string('duree');
            $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ligne_ordonnances');
    }
}