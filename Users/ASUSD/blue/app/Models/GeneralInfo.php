<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'kyc_record_id',
        'first_name',
        'father_name',
        'last_name',
        'first_name_arabic',
        'father_name_arabic',
        'last_name_arabic',
        'mothers_maiden_name',
        'place_of_birth',
        'Number_of_civil_register',
        'gender',
        'marital_status',
        'date_of_birth',
        'email',
        'spouse_name',
        'spouse_profession',
        'place_of_civil_register',
        'place_of_residence',
        'governorate',
        'district',
        'street_name',
        'building_name',
        'floor'
    ];

    public function kycRecord() {
        return $this->belongsTo(KycRecord::class);
    }
}
