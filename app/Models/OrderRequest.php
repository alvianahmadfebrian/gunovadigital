<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'reference_code',
    'customer_name',
    'customer_email',
    'customer_whatsapp',
    'business_name',
    'items',
    'total_amount',
    'notes',
    'status',
])]
class OrderRequest extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total_amount' => 'integer',
        ];
    }
}
