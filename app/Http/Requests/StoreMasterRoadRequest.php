<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterRoadRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // RoadCode dibentuk dari RoadDescription di controller
            'RoadDescription' => ['required','string','max:200'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}
