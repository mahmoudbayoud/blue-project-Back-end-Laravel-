<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploymentInfo extends Model
{
    use HasFactory;
    protected $fillable = ['kyc_record_id', 'employment_status'];

    public function employedInfo()
    {
        return $this->hasOne(EmployedInfo::class);
    }

    public function unemployedInfo()
    {
        return $this->hasOne(UnemployedInfo::class);
    }

    public function selfEmployedInfo()
    {
        return $this->hasOne(SelfEmployedInfo::class);
    }

    public function kycRecord()
    {
        return $this->belongsTo(KycRecord::class);
    }
}
