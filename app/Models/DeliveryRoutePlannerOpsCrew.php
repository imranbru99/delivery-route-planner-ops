<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsCrew extends Model
{
    protected $table = 'b0454_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'phone_no', 'active_crew', 'skill_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
