<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterEquipment extends Model
{
    protected $table = 'MHR_M_RMP_Equipment';
    protected $primaryKey = 'EquipmentID';
    public $incrementing = true; // identity
    public $timestamps = false;  // custom date columns

    protected $fillable = [
        'SiteID',
        'EquipmentCode',
        'EquipmentDescription',
        'Hierarchy',
        'IsActive',
        'CreatedBy',
        'CreatedDate',
        'UpdatedBy',
        'UpdatedDate',
    ];

    protected $casts = [
        'EquipmentID' => 'integer',
        'SiteID' => 'integer',
        'IsActive' => 'boolean',
        'CreatedDate' => 'datetime',
        'UpdatedDate' => 'datetime',
    ];
}

