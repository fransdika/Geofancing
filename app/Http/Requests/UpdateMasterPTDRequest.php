<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterPTDRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // PTDCode di-generate dari PTDShortName di controller
            'PTDShortName' => ['required','string','max:100'],
            'PTDLongName' => ['nullable','string','max:200'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}
