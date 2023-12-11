<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class product_picture extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_picture';
    public $timestamps = false; // variable for without timestamps.
    
}
