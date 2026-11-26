<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attendance extends Model
{
    public const LEVELS = ['100 Level', '200 Level', '300 Level', '400 Level', '500 Level', 'Graduate / Alumni', 'Staff', 'Guest'];

    protected $fillable = ['program_id', 'name', 'name_key', 'department', 'level', 'checked_in_at', 'checked_out_at'];

    protected $casts = ['checked_in_at' => 'datetime', 'checked_out_at' => 'datetime'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /** "  Ade   BAYO " -> "ade bayo" */
    public static function keyFor(string $name): string
    {
        return Str::lower(trim(preg_replace('/\s+/u', ' ', $name)));
    }

    public static function cleanName(string $name): string
    {
        return trim(preg_replace('/\s+/u', ' ', $name));
    }

    public function minutesPresent(): ?int
    {
        return ($this->checked_in_at && $this->checked_out_at) ? $this->checked_in_at->diffInMinutes($this->checked_out_at) : null;
    }
}
