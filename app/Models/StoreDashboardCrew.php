<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreDashboardCrew extends Model
{
    protected $table = 'b0008_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hired_on', 'hours_week', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
