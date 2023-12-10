<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class solution extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'solution';
    //public $timestamps = false; // variable for without timestamps.
    
}
