<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterPitRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // PitCode dibentuk dari PitDescription di controller
            'PitDescription' => ['required','string','max:200'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

