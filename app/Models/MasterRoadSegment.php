<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterRoadSegment extends Model
{
    protected $table = 'MasterRoadSegment';
    protected $primaryKey = 'SegmentID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom date columns

    protected $fillable = [
        'SiteID',
        'SegmentCode',
        'SegmentName',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'SegmentID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

