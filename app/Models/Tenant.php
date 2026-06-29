<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'first_name',
        'last_name',
        'gender',
        'phone',
        'email',
        'national_id',
        'occupation',
        'emergency_contact'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function leaseAgreements()
    {
        return $this->hasMany(LeaseAgreement::class);
    }

    public function maintenanceRequests()
    {
        return $this->hasMany(MaintenanceRequest::class);
    }
}