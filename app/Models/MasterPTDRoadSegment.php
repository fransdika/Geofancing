<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPTDRoadSegment extends Model
{
    protected $table = 'MHR_M_RMP_PTD_RoadSegment';
    protected $primaryKey = 'PTD_RoadSegmentID';
    public $incrementing = true;
    public $timestamps = false; // menggunakan kolom custom di tabel

    protected $fillable = [
        'PTDID',
        'SegmentID',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'PTD_RoadSegmentID' => 'integer',
        'PTDID' => 'integer',
        'SegmentID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];

    public function ptd()
    {
        return $this->belongsTo(MasterPTD::class, 'PTDID', 'PTDID');
    }

    public function segment()
    {
        return $this->belongsTo(MasterRoadSegment::class, 'SegmentID', 'SegmentID');
    }
}

