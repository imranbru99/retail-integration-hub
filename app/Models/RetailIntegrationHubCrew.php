<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailIntegrationHubCrew extends Model
{
    protected $table = 'b0078_crew';

    protected $fillable = ['crew_name', 'shift_name', 'review_on', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
