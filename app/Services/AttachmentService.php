<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentService
{
    /**
     * Store a file to the configured storage disk.
     *
     * @param UploadedFile $file
     * @param string $path  e.g. 'schools/{schoolId}/income'
     * @param string|null $customFilename  optional custom name
     * @return array { path, url, original_name, mime, size }
     */
    public function upload(UploadedFile $file, string $path, string $customFilename = null): array
    {
        $disk = config('filesystems.default');

        if (in_array($disk, ['local', 'public'])) {
            $fullPath = Storage::disk($disk)->path($path);
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0755, true);
            }
        }

        $extension = $file->getClientOriginalExtension();
        $filename = $customFilename
            ? $customFilename
            : Str::uuid()->toString() . '.' . $extension;

        $storedPath = $file->storeAs($path, $filename, $disk);

        return [
            'path' => $storedPath,
            'url' => Storage::disk($disk)->url($storedPath),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => max((int) $file->getSize(), 0),
        ];
    }

    /**
     * Delete a file safely.
     *
     * @param string $path
     * @return bool
     */
    public function delete(string $path): bool
    {
        $disk = config('filesystems.default');
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }
        return false;
    }


    /**
     * Download or stream a stored file securely.
     *
     * @param string $path  The path stored in DB (e.g. attachments/schools/1/income/filename.pdf)
     * @param string|null $downloadName  Optional custom filename for download
     * @return StreamedResponse
     */
    public function download(string $path, ?string $downloadName = null): StreamedResponse
    {
        $disk = config('filesystems.default');

        if (!Storage::disk($disk)->exists($path)) {
            abort(404, 'File not found.');
        }

        $filename = $downloadName ?: basename($path);

        return Storage::disk($disk)->download($path, $filename);
    }
}
