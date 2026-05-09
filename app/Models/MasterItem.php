<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterItem extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto'];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'kategori_master_item', 'master_item_id', 'kategori_id');
    }
}