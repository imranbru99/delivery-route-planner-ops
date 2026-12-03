<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsParty extends Model
{
    protected $table = 'b0454_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'reference_code', 'owner_name', 'handler_name'];

    protected $casts = ['credit_ok' => 'boolean'];
}
