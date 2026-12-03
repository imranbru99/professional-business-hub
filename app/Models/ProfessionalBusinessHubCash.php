<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubCash extends Model
{
    protected $table = 'b0680_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'paid_amount', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
