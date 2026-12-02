<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftNotice extends Model
{
    protected $fillable = ['name', 'amount', 'phone', 'receipt', 'confirmed_at', 'confirmed_by', 'ip'];

    protected $casts = ['confirmed_at' => 'datetime'];

    public function displayName(): string
    {
        return $this->name ?: 'Anonymous';
    }
}
