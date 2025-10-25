<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployedInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'employment_info_id',
        'sector',
        'profession',
        'employer_company_name',
        'date_of_employment',
        'employer_company_address',
        'street',
        'governate',
        'building',
        'annual_income',
    ];

    // العلاقة مع EmploymentInfo
    public function employmentInfo()
    {
        return $this->belongsTo(EmploymentInfo::class);
    }
}
