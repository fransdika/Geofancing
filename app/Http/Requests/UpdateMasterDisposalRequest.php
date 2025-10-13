<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterDisposalRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // DispCode dibentuk dari DispDescription di controller
            'DispDescription' => ['required','string','max:200'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}
