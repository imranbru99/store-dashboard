<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardParty extends Model
{
    protected $table = 'b0008_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'since_on', 'channel_name'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'since_on' => 'date'];
}
