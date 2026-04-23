<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'total_revenue', 'transaction_count'];

    protected $casts = [
        'date' => 'date',
        'total_revenue' => 'decimal:2',
    ];
}
