<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kategori_master_item', function (Blueprint $table) {
            $table->id();
 
        $table->foreignId('master_item_id')
              ->constrained('master_items')
              ->onDelete('cascade');
        
        $table->foreignId('kategori_id')
              ->constrained('categories') 
              ->onDelete('cascade');
    });
    }

    public function down()
    {
        Schema::dropIfExists('kategori_master_item');
    }
};