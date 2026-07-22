<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $fillable = ['commercial_register', 'name', 'sector_type', 'governorate', 'city', 'village',
                            'url', 'num_fields', 'capacity_fields', 'num_isolation_wards','farm_code',
                            'enworkers','outworkers', 'cultivated_area', 'activity1', 'activity2','owner_ssn',
                        ];
    
                            
}
