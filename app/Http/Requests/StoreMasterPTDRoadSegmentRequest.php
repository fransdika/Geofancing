<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterPTDRoadSegmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'PTDID' => ['required', 'integer', 'exists:MHR_M_RMP_PTD,PTDID'],
            'SegmentIDs' => ['required', 'array', 'min:1'],
            'SegmentIDs.*' => ['integer', 'distinct', 'exists:MHR_M_RMP_RoadSegment,SegmentID'],
        ];
    }
}

