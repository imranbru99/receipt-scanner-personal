<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptSlip extends Model
{
    protected $table = 'receipt_slips';

    protected $fillable = ['merchant', 'total', 'bought_on', 'bought'];

    protected $casts = ['total' => 'decimal:2', 'bought_on' => 'date'];
}
