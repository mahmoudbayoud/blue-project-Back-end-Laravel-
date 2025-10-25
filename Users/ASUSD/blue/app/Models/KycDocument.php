<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KycDocument extends Model
{
    use HasFactory;
    protected $fillable = ['kyc_record_id','document_side','file_path'];

    public function kycRecord() {
        return $this->belongsTo(KycRecord::class);
    }
}
