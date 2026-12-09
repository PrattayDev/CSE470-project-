<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabEquipment extends Model
{
    protected $table = 'lab_equipments';

    protected $fillable = [
        'asset_code', 'equipment_name', 'category',
        'total_quantity', 'available_quantity',
        'daily_late_fine_bdt', 'condition_status'
    ];

    public function requisitions()
    {
        return $this->hasMany(EquipmentRequisition::class, 'equipment_id');
    }
}
