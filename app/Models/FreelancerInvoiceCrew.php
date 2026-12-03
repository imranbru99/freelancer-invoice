<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerInvoiceCrew extends Model
{
    protected $table = 'b0650_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'hours_week', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
