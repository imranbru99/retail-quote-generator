<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuoteGeneratorDiary extends Model
{
    protected $table = 'b0059_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
