<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubSupply extends Model
{
    protected $table = 'b0680_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
