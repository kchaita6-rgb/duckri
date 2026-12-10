<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionQueue extends Model
{
    protected $table = 'production_queues';
    protected $fillable = [
        'queue_code', 'product_id', 'order_id', 'title', 'customer_name',
        'qty', 'completed_qty', 'status', 'priority', 'machine_name',
        'assigned_to', 'start_date', 'due_date', 'notes'
    ];
}
