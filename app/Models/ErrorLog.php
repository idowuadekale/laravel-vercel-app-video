<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorLog extends Model
{
    protected $guarded = [];

    protected $casts = ['last_seen_at' => 'datetime', 'resolved_at' => 'datetime'];
}
