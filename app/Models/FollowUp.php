<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;
    protected $guarded = [];
    
    public function followup_type()
    {
        return $this->belongsTo(FollowUpType::class, 'type_of_follow_up', 'id'); 
    }
}
