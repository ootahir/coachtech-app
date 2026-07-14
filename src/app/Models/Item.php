<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'condition_id',
        'name',
        'brand_name',
        'description',
        'price',
        'image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function likedUsers()
    {
        return $this->belongsToMany(User::class, 'likes');
    }

    public function condition()
    {
        return $this->belongsTo(Condition::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function purchase()
    {
        return $this->hasOne(Purchase::class);
    }

    public function purchaseAddress()
    {
        return $this->hasOneThrough(
            PurchaseAddress::class,
            Purchase::class,
            'item_id',
            'purchase_id',
            'id',
            'id'
        );
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_item');
    }

    public function categoryItems()
    {
        return $this->hasMany(CategoryItem::class);
    }
}