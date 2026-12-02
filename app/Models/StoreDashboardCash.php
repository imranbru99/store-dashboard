<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardCash extends Model
{
    protected $table = 'b0008_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'tax_amount', 'currency_code', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
