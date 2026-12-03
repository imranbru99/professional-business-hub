<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalBusinessHubCrew extends Model
{
    protected $table = 'b0680_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'active_crew', 'skill_name', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
