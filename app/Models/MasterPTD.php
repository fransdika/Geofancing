<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPTD extends Model
{
    protected $table = 'MHR_M_RMP_PTD';
    protected $primaryKey = 'PTDID';
    public $incrementing = true;
    public $timestamps = false; // Using custom datetime columns

    protected $fillable = [
        'SiteID',
        'PTDCode',
        'PTDShortName',
        'PTDLongName',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'PTDID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

