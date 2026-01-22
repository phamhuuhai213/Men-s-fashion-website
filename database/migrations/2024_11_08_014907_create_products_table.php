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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table-> string('ten') ->nullable();
            $table -> string('chatlieu') ->nullable();
            $table -> string('gia') ->nullable();
            $table -> string('giamgia') ->nullable();
            $table -> longText('mota') ->nullable();
            $table -> longText('noidung') ->nullable();
            $table -> string('image') ->nullable();
            $table -> string('images') ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
