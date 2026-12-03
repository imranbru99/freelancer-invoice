<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceCash extends Model
{
    protected $table = 'b0650_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'paid_amount', 'reference_code', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
