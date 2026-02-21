<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lead extends Model
{
    use HasFactory;

    public $guarded = [];

    public $timestamps = false;

    public function get_user_name()
    {
        return $this->belongsTo(user::class, 'staff_id', 'id');
    }

    public function stage_name()
    {
        return $this->belongsTo(stageid::class, 'lead_stage_id', 'id');
    }
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_type', 'id');
    }
    public function industry()
    {
        return $this->belongsTo(Industry::class, 'industry_type', 'id');
    }
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_type', 'id');
    }
    public function followup_details()
    {
        return $this->hasMany(followsup::class, 'lead_id', 'id');
    }

    public function latestFollowupDetail()
    {
        return $this->hasOne(followsup::class, 'lead_id', 'id')->latest('followup_date'); // Replace `date` with the actual column storing follow-up dates
    }
}
