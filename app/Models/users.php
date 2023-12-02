<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class users extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'users';
    //public $timestamps = false; // variable for without timestamps.
    
}
