<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPit extends Model
{
    protected $table = 'MHR_M_RMP_Pit';
    protected $primaryKey = 'PitID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom date columns

    protected $fillable = [
        'SiteID',
        'PitCode',
        'PitDescription',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'PitID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

