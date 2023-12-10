<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class product extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product';
    //public $timestamps = false; // variable for without timestamps.
    
}
