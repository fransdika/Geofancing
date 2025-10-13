<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterWaypointRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // WayPointCode dibentuk dari WayPointName di controller
            'WayPointName' => ['required','string','max:150'],
            'SegmentID' => ['required','integer'],
            'RoutePointX' => ['nullable','numeric'],
            'RoutePointY' => ['nullable','numeric'],
            'Latitude' => ['nullable','numeric','between:-90,90'],
            'Longitude' => ['nullable','numeric','between:-180,180'],
            'Elevasi' => ['nullable','numeric'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}
