<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    // Field yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'asset_code', 
        'name', 
        'category_id', 
        'room_id', 
        'quantity', 
        'status', 
        'image'
    ];

    /**
     * Relasi: Satu Aset memiliki satu Kategori (Many to One)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Satu Aset berada di satu Ruangan (Many to One)
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}