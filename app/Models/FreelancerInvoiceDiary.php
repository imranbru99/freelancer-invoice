<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceDiary extends Model
{
    protected $table = 'b0650_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
