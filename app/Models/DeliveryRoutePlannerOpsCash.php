<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRoutePlannerOpsCash extends Model
{
    protected $table = 'b0454_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'late_fee', 'money_note', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
