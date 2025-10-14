<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSite extends Model
{
    protected $table = 'MHR_M_RMP_Site';
    protected $primaryKey = 'SiteID';
    public $incrementing = false; // manual input
    public $timestamps = false;   // custom date columns
    protected $keyType = 'int';

    protected $fillable = [
        'SiteID',
        'SiteName',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

