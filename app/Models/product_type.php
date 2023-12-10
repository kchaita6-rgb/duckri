<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class product_type extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_type';
    public $timestamps = false; // variable for without timestamps.
    
}
