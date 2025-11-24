<?php

namespace App\Traits;

use App\Models\File as UploadedFileModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

trait FileUploadable
{
    protected function baseUploadsPath(string $pathPrefix): string
    {
        $normalized = ltrim($pathPrefix, '/');
        return 'uploads/' . $normalized;
    }

    /**
     * Store an uploaded file and attach it to a morphable model via files() relation.
     */
    protected function uploadAndAttachFile(
        Model $fileable,
        UploadedFile $file,
        string $type,
        string $pathPrefix,
        array $meta = [],
        ?string $disk = null
    ): UploadedFileModel {
        $disk = $disk ?: 'public';
        $path = $this->baseUploadsPath($pathPrefix);
        $storedPath = $file->store($path, $disk);

        return $fileable->files()->create([
            'type' => $type,
            'path' => $storedPath,
            'disk' => $disk,
            'original_name' => $file->getClientOriginalName(),
            'uploaded_by' => Auth::id(),
            'meta' => array_merge($meta, [
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension(),
            ]),
        ]);
    }

    /**
     * Convenience for multiple files of the same type.
     */
    protected function uploadAndAttachMany(
        Model $fileable,
        array $files,
        ?string $disk = null
    ): array {
        $created = [];
        foreach ($files as $f) {
            $created[] = $this->uploadAndAttachFile(
                $fileable,
                $f['file'],
                $f['type'],
                $f['path'],
                $f['meta'] ?? [],
                $disk ?: 'public'
            );
        }
        return $created;
    }
}
