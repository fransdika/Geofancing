<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterWaypoint extends Model
{
    protected $table = 'MasterWaypoint';
    protected $primaryKey = 'WayPointID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom dates

    protected $fillable = [
        'SiteID',
        'WayPointCode',
        'WayPointName',
        'SegmentID',
        'RoutePointX',
        'RoutePointY',
        'Latitude',
        'Longitude',
        'Elevasi',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'WayPointID' => 'integer',
        'SiteID' => 'integer',
        'SegmentID' => 'integer',
        'RoutePointX' => 'float',
        'RoutePointY' => 'float',
        'Latitude' => 'float',
        'Longitude' => 'float',
        'Elevasi' => 'float',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}
