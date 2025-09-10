<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'review';
    public $timestamps = true;

    protected $with = ['produk', 'user'];

    protected $fillable = [
        'id_customer',
        'id_produk',
        'rating',
        'komentar',
        'id_order_detail',
    ];

    // Relasi ke User (customer yang kasih review)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_customer', 'id');
    }

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id');
    }

    // Relasi ke detail order
    public function order_detail()
    {
        return $this->belongsTo(OrderDetail::class, 'id_order_detail', 'id');
    }
}
