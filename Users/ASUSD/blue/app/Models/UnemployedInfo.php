<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnemployedInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'employment_info_id',
        'reason_of_unemployment',
        'previous_occupation',
        'source_of_income',
        'estimated_annual_income',
    ];

    // العلاقة مع EmploymentInfo
    public function employmentInfo()
    {
        return $this->belongsTo(EmploymentInfo::class);
    }
}
