<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class blog extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'blog';
    //public $timestamps = false; // variable for without timestamps.
    
}
