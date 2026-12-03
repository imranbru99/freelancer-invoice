<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceParty extends Model
{
    protected $table = 'b0650_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'opened_on', 'handler_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date'];
}
