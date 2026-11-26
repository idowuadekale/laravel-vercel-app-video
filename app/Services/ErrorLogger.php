<?php

namespace App\Services;

use App\Models\ErrorLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/** Stores real application errors for the Developer health page. Must never throw. */
class ErrorLogger
{
    public static function capture(Throwable $e): void
    {
        try {
            if (! Schema::hasTable('error_logs')) {
                return;
            }

            $request = app()->runningInConsole() ? null : request();
            $fingerprint = md5(get_class($e).'|'.$e->getFile().'|'.$e->getLine().'|'.Str::limit($e->getMessage(), 200, ''));

            $log = ErrorLog::firstOrNew(['fingerprint' => $fingerprint]);
            $isNew = ! $log->exists;

            // safety valve: a bug that produces endless different messages must not fill the database
            if ($isNew && ErrorLog::count() >= 500) {
                return;
            }

            $log->fill([
                'class' => get_class($e),
                'message' => Str::limit($e->getMessage(), 600, ''),
                'file' => str_replace(base_path().DIRECTORY_SEPARATOR, '', $e->getFile()),
                'line' => $e->getLine(),
                'method' => $request?->method(),
                'url' => $request ? Str::limit($request->fullUrl(), 500, '') : 'console',
                'user_id' => auth()->id(),
                'ip' => $request?->ip(),
                'user_agent' => $request ? Str::limit((string) $request->userAgent(), 250, '') : null,
                'trace' => Str::limit($e->getTraceAsString(), 6000, ''),
                'last_seen_at' => now(),
                'resolved_at' => null,
            ]);
            $log->occurrences = $isNew ? 1 : ($log->occurrences + 1);
            $log->save();

            if ($isNew) {
                self::alert($log);
            }
        } catch (Throwable $ignored) {
            // logging must never make things worse
        }
    }

    /** E-mail the developer(s), at most once every 30 minutes, only in production. */
    private static function alert(ErrorLog $log): void
    {
        try {
            if (! app()->environment('production') || ! Cache::add('error-alert-sent', 1, 1800)) {
                return;
            }

            $to = User::where('role', 'developer')->pluck('email')->all();
            if (! $to) {
                return;
            }

            $text = "A new error was recorded on the LASU C&S website.\n\n"
                .$log->class."\n".$log->message."\n\n"
                .($log->file ? $log->file.':'.$log->line."\n" : '')
                .'Page: '.$log->url."\n\n"
                .'Details: '.url('/developer/health')."\n";

            Mail::raw($text, fn ($m) => $m->to($to)->subject('Website error: '.Str::limit($log->message, 70, '')));
        } catch (Throwable $ignored) {
        }
    }
}
