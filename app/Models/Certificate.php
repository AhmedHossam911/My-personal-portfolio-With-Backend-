<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'name',
        'issuer',
        'issue_date',
        'credential_url',
        'logo',
        'order',
        'is_visible',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'is_visible' => 'boolean',
    ];
    //
}
