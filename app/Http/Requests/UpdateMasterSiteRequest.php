<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMasterSiteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('site_master')?->SiteID ?? null;
        return [
            // SiteID tidak diubah saat edit
            'SiteName' => ['required','string','max:150','unique:MHR_M_RMP_Site,SiteName,'.($id ?? 'NULL').',SiteID'],
            'IsActive' => ['sometimes','boolean'],
        ];
    }
}

