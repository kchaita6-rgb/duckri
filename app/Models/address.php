<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class address extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'address';
    //public $timestamps = false; // variable for without timestamps.
    
}
