<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuoteGeneratorCrew extends Model
{
    protected $table = 'b0059_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
