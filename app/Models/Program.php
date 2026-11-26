<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'time',
        'name',
        'semester',
        'details',
        'image',
        'rsvp',
        'slug',
        'updated_by',
    ];

    protected static function booted()
    {
        static::creating(function (Program $program) {
            $program->checkin_token = $program->checkin_token ?: \Illuminate\Support\Str::random(12);
        });
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
