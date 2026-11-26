<?php

namespace App\Services;

use App\Models\AuditTrail;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public static function log($action, $model, $changes = null)
    {
        AuditTrail::create([
            'user_name' => auth()->check() ? auth()->user()->name : 'Guest',
            'action'    => $action,
            'model'     => class_basename($model),
            'model_id'  => $model->id,
            'changes'   => $changes,
            'ip_address'=> Request::ip(),
            'device'    => Request::header('User-Agent'),
        ]);
    }

    public static function created($model): void
    {
        self::log('created', $model, ['created_fields' => $model->toArray()]);
    }

    /** Logs only when something really changed. Call right after $model->update(). */
    public static function updated($model, array $old): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if ($changes) {
            self::log('updated', $model, [
                'old' => array_intersect_key($old, $changes),
                'new' => $changes,
            ]);
        }
    }

    public static function deleted($model, array $old): void
    {
        self::log('deleted', $model, ['deleted_fields' => $old]);
    }
}
