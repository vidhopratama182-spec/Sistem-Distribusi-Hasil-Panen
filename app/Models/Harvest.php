<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    use HasFactory;

    protected $fillable = [
        'farmer_id',
        'product_type',
        'quantity',
        'unit',
        'harvest_date',
        'location',
        'description',
        'status', // ready, distributed, sold
        'price_per_unit',
    ];

    protected $casts = [
        'harvest_date' => 'datetime',
        'quantity' => 'float',
        'price_per_unit' => 'float',
    ];

    // Relationships
    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price_per_unit;
    }
}
