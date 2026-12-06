<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'ticket_code',
        'full_name',
        'document_type',
        'document_number',
        'address',
        'district',
        'phone',
        'email',
        'is_minor',
        'guardian_name',
        'branch',
        'incident_date',
        'item_type',
        'claimed_amount',
        'item_description',
        'claim_type',
        'detail',
        'request_detail',
        'attachments',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_minor' => 'boolean',
            'incident_date' => 'date',
            'claimed_amount' => 'decimal:2',
            'attachments' => 'array',
        ];
    }
}
