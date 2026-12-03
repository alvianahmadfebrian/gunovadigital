<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'whatsapp',
    'company',
    'topic',
    'product_interest',
    'message',
    'status',
])]
class ContactInquiry extends Model {}
