<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kos_id',
        'user_id',
        'name',
        'email',
        'phone',
        'booking_date',
        'duration_months',
        'total_cost',
        'status'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_cost' => 'decimal:2'
    ];

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
