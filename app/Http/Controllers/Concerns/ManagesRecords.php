<?php

namespace App\Http\Controllers\Concerns;

use App\Services\AuditService;
use App\Services\CloudinaryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * The one place that knows how to validate, save, upload/delete the image
 * and write the audit trail. Controllers just say WHAT to save.
 *
 * $prepare (optional) receives the validated data and the existing record
 * (null when creating) and returns the data to save, e.g. to build a slug.
 */
trait ManagesRecords
{
    protected function storeRecord(string $modelClass, Request $request, array $rules, ?callable $prepare = null, string $folder = 'imageUpload', string $imageField = 'image'): Model
    {
        $data = $request->validate($rules);
        $data = $prepare ? $prepare($data, null) : $data;
        $data = $this->withUpdater(new $modelClass, $data);
        $data = $this->withImage($request, $data, null, $folder, $imageField);

        $record = $modelClass::create($data);
        AuditService::created($record);

        return $record;
    }

    protected function updateRecord(Model $record, Request $request, array $rules, ?callable $prepare = null, string $folder = 'imageUpload', string $imageField = 'image'): Model
    {
        $data = $request->validate($rules);
        $data = $prepare ? $prepare($data, $record) : $data;
        $data = $this->withUpdater($record, $data);
        $data = $this->withImage($request, $data, $record, $folder, $imageField);

        $old = $record->getOriginal();
        $record->update($data);
        AuditService::updated($record, $old);

        return $record;
    }

    protected function deleteRecord(Model $record, string $imageField = 'image'): void
    {
        $old = $record->toArray();

        app(CloudinaryService::class)->delete($record->{$imageField} ?? null);
        $record->delete();

        AuditService::deleted($record, $old);
    }

    /** For single-row settings tables (social links, landing page, administration year). */
    protected function saveSingleton(string $modelClass, Request $request, array $rules, string $imageField = 'image'): Model
    {
        $data = $request->validate($rules);
        $data = $this->withUpdater(new $modelClass, $data);

        $existing = $modelClass::first();
        $data = $this->withImage($request, $data, $existing, 'imageUpload', $imageField);

        $old = $existing ? $existing->getOriginal() : [];
        $record = $modelClass::updateOrCreate([], $data);

        $existing ? AuditService::updated($record, $old) : AuditService::created($record);

        return $record;
    }

    /** Record that was changed most recently (shown as "last updated" on admin pages). */
    protected function lastTouched(string $modelClass): ?Model
    {
        return $modelClass::orderByRaw('GREATEST(created_at, updated_at) DESC')->first();
    }

    private function withUpdater(Model $model, array $data): array
    {
        if (in_array('updated_by', $model->getFillable(), true)) {
            $data['updated_by'] = Auth::id();
        }

        return $data;
    }

    private function withImage(Request $request, array $data, ?Model $existing, string $folder, string $field): array
    {
        if ($request->hasFile($field)) {
            $cloud = app(CloudinaryService::class);
            $data[$field] = $cloud->upload($request->file($field), $folder);
            // delete the old one only after the new upload succeeded
            $cloud->delete($existing?->{$field});
        } else {
            unset($data[$field]);
        }

        return $data;
    }
}
