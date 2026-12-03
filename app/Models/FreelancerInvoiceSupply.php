<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceSupply extends Model
{
    protected $table = 'b0650_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'contact_name', 'quality_ok', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
