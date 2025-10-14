<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterDisposal extends Model
{
    protected $table = 'MHR_M_RMP_Disposal';
    protected $primaryKey = 'DispID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom date columns

    protected $fillable = [
        'SiteID',
        'DispCode',
        'DispDescription',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'DispID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

