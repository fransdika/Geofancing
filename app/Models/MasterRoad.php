<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterRoad extends Model
{
    protected $table = 'MHR_M_RMP_Road';
    protected $primaryKey = 'RoadID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom date columns

    protected $fillable = [
        'SiteID',
        'RoadCode',
        'RoadDescription',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'RoadID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

