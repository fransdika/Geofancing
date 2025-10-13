<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterEquipmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['nullable','integer'],
            // EquipmentCode dibentuk dari EquipmentDescription di controller
            'EquipmentDescription' => ['required','string','max:200'],
            'Hierarchy' => ['nullable','string','max:100'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

