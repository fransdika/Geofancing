<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterRoadSegmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // SegmentCode dibentuk dari SegmentName di controller
            'SegmentName' => ['required','string','max:150'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

