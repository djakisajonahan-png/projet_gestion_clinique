<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLigneOrdonnancesFinalTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('ligne_ordonnances');
        Schema::create('ligne_ordonnances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ordonnance_id');
            $table->unsignedBigInteger('medicament_id');
            $table->string('dosage');
            $table->string('duree');
            $table->text('instructions')->nullable();
            $table->timestamps();

            $table->foreign('ordonnance_id')->references('id')->on('ordonnances')->onDelete('cascade');
            $table->foreign('medicament_id')->references('id')->on('medicaments')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('ligne_ordonnances');
    }
}