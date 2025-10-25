<?php

namespace App\Http\Controllers;

use App\Models\EmployedInfo;
use App\Models\EmploymentInfo;
use App\Models\GeneralInfo;
use App\Models\KycDocument;
use App\Models\KycRecord;
use App\Models\SelfemployedInfo;
use App\Models\UnemployedInfo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function submitKyc(Request $request)
    {
        DB::beginTransaction();

        try {
            $userData = json_decode($request->user_info, true);
            $user = User::create($userData);


            $kycRecordData = json_decode($request->kyc_record, true);
            $kycRecord = KycRecord::create([
                'user_id' => $user->id,
                'document_type' => $kycRecordData['document_type'],

            ]);


            $basicInfoData = json_decode($request->basic_info, true);
            $basicInfoData['kyc_record_id'] = $kycRecord->id;
            GeneralInfo::create($basicInfoData);


            $employmentInfoData = json_decode($request->employment_info, true);
            $employmentInfoData['kyc_record_id'] = $kycRecord->id;
            $employmentInfo = EmploymentInfo::create($employmentInfoData);


            if ($employmentInfoData['employment_status'] === 'employed') {
                $empData = json_decode($request->employed_info, true);
                $empData['employment_info_id'] = $employmentInfo->id;
                EmployedInfo::create($empData);
            } elseif ($employmentInfoData['employment_status'] === 'self_employed') {
                $empData = json_decode($request->self_employed_info, true);
                $empData['employment_info_id'] = $employmentInfo->id;
                SelfEmployedInfo::create($empData);
            } elseif ($employmentInfoData['employment_status'] === 'unemployed') {
                $empData = json_decode($request->unemployed_info, true);
                $empData['employment_info_id'] = $employmentInfo->id;
                UnemployedInfo::create($empData);
            }


            foreach (['front', 'back', 'selfie'] as $side) {
                if ($request->hasFile($side)) {
                    $path = $request->file($side)->store('kyc_documents', 'public');
                } else if ($request->has($side)) {
                    $imageData = $request->$side;
                    if (str_starts_with($imageData, 'data:image')) {
                        $image = str_replace('data:image/png;base64,', '', $imageData);
                        $image = str_replace(' ', '+', $image);
                        $filename = 'kyc_' . uniqid() . '.png';
                        Storage::disk('public')->put('kyc_documents/'.$filename, base64_decode($image));
                        $path = 'kyc_documents/'.$filename;
                    }
                }

                if (!empty($path)) {
                    KycDocument::create([
                        'kyc_record_id' => $kycRecord->id,
                        'document_side' => $side,
                        'file_path' => $path,
                    ]);
                }}

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'KYC submitted successfully',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

}
