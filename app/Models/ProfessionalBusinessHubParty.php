<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubParty extends Model
{
    protected $table = 'b0680_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'money_amount', 'handler_name', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
