<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    // Define which attributes are mass-assignable (fillable)
    protected $fillable = [
        'vehicle_number',
        'fine_amount',
        'status',
    ];

    // Optionally, you can define the table name if it's not the default (fines)
    // protected $table = 'fines';

    // Define the attributes that should be cast to a specific type
    protected $casts = [
        'fine_amount' => 'decimal:2', // Cast fine_amount to a decimal
    ];

    // Add any custom methods or relationships here if needed
}
