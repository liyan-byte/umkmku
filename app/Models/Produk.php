<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Maize\Markable\Markable;
use Maize\Markable\Models\Favorite;
use App\Models\Review;

class Produk extends Model
{
    use HasFactory, Markable;

    protected $table = 'produk';
    protected $guarded = ['nama']; // kalau mau lebih aman bisa pakai guarded = []
    protected $with = ['user'];

    protected static $marks = [
        Favorite::class,
    ];

    // Relasi ke order detail
    public function order_detail()
    {
        return $this->hasMany(Order_detail::class, 'produk_id', 'id');
    }

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    // Relasi ke user/owner produk
    public function user()
    {
        return $this->belongsTo(User::class, 'id_owner', 'id');
    }

    // Relasi ke review
    public function review()
    {
        return $this->hasMany(Review::class, 'id_produk', 'id');
    }

    // Relasi ke wishlist
    public function wishlist_detail()
    {
        return $this->hasMany(Wishlist_detail::class, 'produk_id', 'id');
    }
}
