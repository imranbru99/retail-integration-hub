<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailIntegrationHubRecord extends Model
{
    protected $table = 'b0078_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'tax_amount', 'sequence_no'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
