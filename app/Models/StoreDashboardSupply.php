<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardSupply extends Model
{
    protected $table = 'b0008_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
