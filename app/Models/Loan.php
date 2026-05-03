<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Sesuaikan dengan kolom di image_3d1a8e.jpg
    protected $fillable = [
        'user_id', 
        'asset_id', 
        'loan_quantity', 
        'loan_date', 
        'return_date', 
        'status', 
        'note'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function asset() {
        return $this->belongsTo(Asset::class);
    }
}