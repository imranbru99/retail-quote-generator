<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuoteGeneratorParty extends Model
{
    protected $table = 'b0059_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'city_name', 'renewal_on'];

    protected $casts = ['last_visit_on' => 'date', 'renewal_on' => 'date'];
}
