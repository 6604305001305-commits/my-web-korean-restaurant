<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'category_id',
        'name',
        'name_en',
        'slug',
        'description',
        'ingredients',
        'price',
        'image',
        'is_spicy',
        'is_vegetarian',
        'is_popular',
        'is_available',
        'sort_order'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_spicy' => 'boolean',
        'is_vegetarian' => 'boolean',
        'is_popular' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
