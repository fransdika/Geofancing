<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterPTDRoadSegmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'PTDID' => ['required', 'integer', 'exists:MHR_M_RMP_PTD,PTDID'],
            'SegmentID' => ['required', 'integer', 'exists:MHR_M_RMP_RoadSegment,SegmentID'],
            'IsActive' => ['sometimes', 'boolean'],
        ];
    }
}

