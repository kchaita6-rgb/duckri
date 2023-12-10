<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class product_category extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_category';
    public $timestamps = false; // variable for without timestamps.
    
}
