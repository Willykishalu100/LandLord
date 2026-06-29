<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_agreement_id',
        'amount',
        'payment_method',
        'reference_number',
        'payment_date',
        'status',
        'notes'
    ];

    public function leaseAgreement()
    {
        return $this->belongsTo(LeaseAgreement::class);
    }
}