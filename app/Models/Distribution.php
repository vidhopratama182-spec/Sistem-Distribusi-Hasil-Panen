<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'harvest_id',
        'collector_id',
        'quantity_distributed',
        'distribution_date',
        'location_pickup',
        'location_delivery',
        'status', // pending, in_transit, delivered
        'notes',
        'price_per_unit',
    ];

    protected $casts = [
        'distribution_date' => 'datetime',
        'quantity_distributed' => 'float',
        'price_per_unit' => 'float',
    ];

    // Relationships
    public function harvest()
    {
        return $this->belongsTo(Harvest::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getTotalRevenueAttribute()
    {
        return $this->quantity_distributed * $this->price_per_unit;
    }
}
