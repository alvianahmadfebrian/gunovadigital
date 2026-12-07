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
    'service_type',
    'product_interest',
    'project_title',
    'reference_url',
    'message',
    'timeline',
    'preferred_contact_time',
    'source_context',
    'status',
])]
class ContactInquiry extends Model {}
