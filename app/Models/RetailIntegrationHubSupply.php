<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailIntegrationHubSupply extends Model
{
    protected $table = 'b0078_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
