<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class phone_number extends Model
{
    use HasFactory;
    protected $guarded = [];
    public $table="phone_numbers";
    
    public $timestamps=false;
}
