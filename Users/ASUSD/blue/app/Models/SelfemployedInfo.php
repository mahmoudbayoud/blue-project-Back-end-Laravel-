<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelfemployedInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'employment_info_id',
        'nature_of_business',
        'profession',
        'business_name',
        'number_of_years_in_business',
        'business_address',
        'governate',
        'street',
        'building',
        'annual_income',
        'other_source_of_income',
    ];

    // العلاقة مع EmploymentInfo
    public function employmentInfo()
    {
        return $this->belongsTo(EmploymentInfo::class);
    }
}
