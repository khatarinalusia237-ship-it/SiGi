<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanRecord extends Model
{
    protected $fillable = [
        'anonymous_id',
        'profile_code',
        'profile_label',
        'process_seconds',
        'plaque',
        'debris',
        'gingiva',
        'quality',
        'status',
        'note',
    ];
}
