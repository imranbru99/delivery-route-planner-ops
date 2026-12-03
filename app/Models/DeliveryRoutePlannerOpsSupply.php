<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsSupply extends Model
{
    protected $table = 'b0454_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'preferred', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
