<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardDiary extends Model
{
    protected $table = 'b0008_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
