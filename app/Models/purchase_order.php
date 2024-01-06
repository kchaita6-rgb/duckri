<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class purchase_order extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'purchase_order';
    //public $timestamps = false; // variable for without timestamps.
    
}
