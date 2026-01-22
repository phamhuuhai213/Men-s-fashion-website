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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table -> string('ten') -> nulltable();
            $table -> string('dienthoai') -> nulltable();
            $table -> string('email') -> nulltable();
            $table -> string('thanhpho') -> nulltable();
            $table -> string('quanhuyen') -> nulltable();
            $table -> string('phuongxa') -> nulltable();
            $table -> string('diachi') -> nulltable();
            $table -> string('ghichu') -> nulltable();
            $table -> string('chitiet') -> nulltable();
            $table -> integer('trangthai') -> default(0) ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
