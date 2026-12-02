<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailIntegrationHubParty extends Model
{
    protected $table = 'b0078_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'opted_in', 'account_name', 'handler_name'];

    protected $casts = ['opted_in' => 'boolean'];
}
