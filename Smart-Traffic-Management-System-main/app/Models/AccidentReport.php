<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccidentReport extends Model
{
    use HasFactory;

    // Optional: If you want to allow mass assignment
    protected $fillable = ['latitude', 'longitude', 'description', 'severity'];
}
