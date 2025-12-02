<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'price',
        'image_url',
        'photo1',
        'photo2',
        'photo3',
        'photo4',
        'photo5',
        'status',
        'has_wifi',
        'has_laundry',
        'total_bedrooms',
        'total_bathrooms',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'has_wifi' => 'boolean',
        'has_laundry' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
