<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class solution_picture extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'solution_picture';
    public $timestamps = false; // variable for without timestamps.
    
}
