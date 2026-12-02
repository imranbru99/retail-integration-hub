<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailIntegrationHubDiary extends Model
{
    protected $table = 'b0078_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'severity', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
