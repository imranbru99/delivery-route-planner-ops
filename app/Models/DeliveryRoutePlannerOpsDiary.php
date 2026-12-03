<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsDiary extends Model
{
    protected $table = 'b0454_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'follow_up_on', 'closed_flag', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
