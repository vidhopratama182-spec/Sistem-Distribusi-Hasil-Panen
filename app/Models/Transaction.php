<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_id',
        'farmer_id',
        'collector_id',
        'amount',
        'transaction_type', // payment, refund
        'payment_method',
        'transaction_date',
        'status', // pending, completed, cancelled
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'amount' => 'float',
    ];

    // Relationships
    public function distribution()
    {
        return $this->belongsTo(Distribution::class);
    }

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collector_id');
    }
}
