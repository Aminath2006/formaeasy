<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up():void
    {
        Schema::create('reductions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('pourcentage', 5, 2);
            $table->longText('description')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->unsignedBigInteger('insert_by')->nullable();
            $table->foreign('insert_by')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('update_by')->nullable();
            $table->foreign('update_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down():void
    {
        Schema::dropIfExists('reductions');
    }
};
