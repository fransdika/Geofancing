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
            'SiteID' => ['required','integer','unique:MasterSite,SiteID'],
            'SiteName' => ['required','string','max:150','unique:MasterSite,SiteName'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

