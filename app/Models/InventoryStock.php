<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStock extends Model
{
    protected $table = 'inventory_stocks';
    protected $fillable = [
        'product_id', 'sku', 'item_name', 'category_name',
        'current_qty', 'min_qty', 'unit', 'location', 'last_restocked_at'
    ];
}
