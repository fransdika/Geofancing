<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterSiteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'SiteID' => ['required','integer','unique:MHR_M_RMP_Site,SiteID'],
            'SiteName' => ['required','string','max:150','unique:MHR_M_RMP_Site,SiteName'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

