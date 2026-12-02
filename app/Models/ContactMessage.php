<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'ip', 'read_at', 'replied_at'];

    protected $casts = ['read_at' => 'datetime', 'replied_at' => 'datetime'];

    /** Digits for wa.me links. Nigerian numbers written as 080... become 23480... */
    public function whatsappDigits(): ?string
    {
        return self::digits($this->phone);
    }

    public static function digits(?string $phone): ?string
    {
        $d = preg_replace('/\D+/', '', (string) $phone);
        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '00')) {
            $d = substr($d, 2);
        } elseif (str_starts_with($d, '0') && strlen($d) === 11) {
            $d = '234'.substr($d, 1);
        }

        return strlen($d) >= 10 ? $d : null;
    }

    public function status(): string
    {
        return $this->replied_at ? 'replied' : ($this->read_at ? 'read' : 'new');
    }
}
