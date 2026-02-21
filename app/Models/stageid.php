<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class stageid extends Model
{
    use HasFactory;
    
     public $table="lead_stages";
    
    protected $guarded=[];
    
    public $timestamps=false;
}
