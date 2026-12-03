<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubRecord extends Model
{
    protected $table = 'b0680_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'owner_name', 'money_amount', 'tax_amount'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
