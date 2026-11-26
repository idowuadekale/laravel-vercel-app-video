<?php

namespace App\Services\Backup;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Uploads to the owner's own Google Drive using an OAuth refresh token (setup: BACKUP_SETUP.md). */
class GoogleDriveDestination implements BackupDestination
{
    private ?string $token = null;

    public function name(): string
    {
        return 'drive';
    }

    public function configured(): bool
    {
        return filled(config('services.google_drive.client_id'))
            && filled(config('services.google_drive.client_secret'))
            && filled(config('services.google_drive.refresh_token'));
    }

    public function put(string $filename, string $gzData): array
    {
        $token = $this->token();
        $folder = $this->folder($token);

        // resumable upload = two plain requests: open a session, then send the bytes
        $init = Http::withToken($token)->timeout(20)
            ->withHeaders(['X-Upload-Content-Type' => 'application/gzip', 'X-Upload-Content-Length' => (string) strlen($gzData)])
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=resumable', ['name' => $filename, 'parents' => [$folder]]);

        $session = $init->header('Location');
        if ($init->failed() || ! $session) {
            throw new RuntimeException('Google Drive refused the upload ('.$init->status().'): '.$this->reason($init));
        }

        $up = Http::withToken($token)->timeout(60)->withBody($gzData, 'application/gzip')->put($session);
        if ($up->failed() || ! $up->json('id')) {
            throw new RuntimeException('Google Drive upload failed ('.$up->status().'): '.$this->reason($up));
        }

        return ['id' => $up->json('id'), 'name' => $up->json('name') ?? $filename];
    }

    private function token(): string
    {
        if ($this->token) {
            return $this->token;
        }

        $res = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google_drive.client_id'),
            'client_secret' => config('services.google_drive.client_secret'),
            'refresh_token' => config('services.google_drive.refresh_token'),
            'grant_type' => 'refresh_token',
        ]);

        if ($res->failed() || ! $res->json('access_token')) {
            throw new RuntimeException('Google sign-in failed: '.($res->json('error_description') ?? $res->json('error') ?? $res->status()));
        }

        return $this->token = $res->json('access_token');
    }

    /** The app keeps its own folder ("LASU CNS Backups"), created on first use. */
    private function folder(string $token): string
    {
        $id = Setting::value('drive_folder_id');

        if ($id) {
            $check = Http::withToken($token)->timeout(15)->get('https://www.googleapis.com/drive/v3/files/'.$id, ['fields' => 'id,trashed']);
            if ($check->successful() && ! $check->json('trashed')) {
                return $id;
            }
        }

        $res = Http::withToken($token)->timeout(20)->post('https://www.googleapis.com/drive/v3/files', [
            'name' => 'LASU CNS Backups',
            'mimeType' => 'application/vnd.google-apps.folder',
        ]);
        if ($res->failed() || ! $res->json('id')) {
            throw new RuntimeException('Could not create the Drive folder ('.$res->status().'): '.$this->reason($res));
        }

        Setting::put('drive_folder_id', $res->json('id'));

        return $res->json('id');
    }

    private function reason($response): string
    {
        return (string) ($response->json('error.message') ?? $response->json('error_description') ?? substr($response->body(), 0, 150));
    }
}
