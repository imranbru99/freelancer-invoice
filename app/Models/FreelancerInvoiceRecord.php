<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceRecord extends Model
{
    protected $table = 'b0650_record';

    protected $fillable = ['invoice_no', 'bill_to', 'tax_amount', 'opened_on', 'priority_band', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2', 'opened_on' => 'date'];
}
