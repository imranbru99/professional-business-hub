<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubDiary extends Model
{
    protected $table = 'b0680_diary';

    protected $fillable = ['owner_name', 'witness_name', 'minutes_spent', 'cost_impact', 'diary_note', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
