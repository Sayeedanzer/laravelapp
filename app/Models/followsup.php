<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class followsup extends Model
{
    use HasFactory;
    
    public $table="followups_data";
    
    protected $guarded=[];
    
    public $timestamps=false;
    // lead_id 
       public function lead_type()
        {
            return $this->belongsTo(lead::class,'lead_id','id'); // Replace `date` with the actual column storing follow-up dates
        }
    
}
