<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class product_brand extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_brand';
    public $timestamps = false; // variable for without timestamps.
    
}
