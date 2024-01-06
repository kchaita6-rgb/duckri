<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class relate_order_product extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'relate_order_product';
    public $timestamps = false; // variable for without timestamps.
    
}
