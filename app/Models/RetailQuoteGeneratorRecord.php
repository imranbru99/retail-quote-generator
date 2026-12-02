<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuoteGeneratorRecord extends Model
{
    protected $table = 'b0059_record';

    protected $fillable = ['quote_no', 'prospect_name', 'valid_until', 'quote_state', 'follow_up_on', 'condition_note'];

    protected $casts = ['valid_until' => 'date', 'follow_up_on' => 'date'];
}
