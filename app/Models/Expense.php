<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'title',
        'amount',
        'expense_date',
        'category',
        'description'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}