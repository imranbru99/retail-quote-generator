<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailQuoteGeneratorCash extends Model
{
    protected $table = 'b0059_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'tax_amount', 'reference_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
