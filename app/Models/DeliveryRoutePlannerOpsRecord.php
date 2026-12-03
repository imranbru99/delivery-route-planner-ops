<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsRecord extends Model
{
    protected $table = 'b0454_record';

    protected $fillable = ['stop_name', 'route_code', 'stop_seq', 'trip_cost', 'departed_at', 'condition_note'];

    protected $casts = ['trip_cost' => 'decimal:2', 'departed_at' => 'datetime'];
}
