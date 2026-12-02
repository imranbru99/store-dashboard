<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardRecord extends Model
{
    protected $table = 'b0008_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'owner_name', 'condition_note'];

    protected $casts = [];
}
