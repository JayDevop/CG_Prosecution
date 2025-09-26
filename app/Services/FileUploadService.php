<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class FileUploadService
{
    protected array $uploadedPaths = [];

    /**
     * Upload single or multiple files and return metadata (DB-ready keys).
     *
     * @param UploadedFile|UploadedFile[] $files
     * @param string $path  e.g. "Notifications/Dept_12"
     * @param string $disk  e.g. 'custom_private' or 'public'
     * @param string|null $prefix e.g. 'Doc_' to match your existing naming
     * @return array|array[]
     * @throws Exception
     */
    public function upload(UploadedFile|array $files, string $path, string $disk = 'public', ?string $prefix = 'Doc_'): array
    {
        if (is_array($files)) {
            return array_map(fn($file) => $this->storeFile($file, $path, $disk, $prefix), $files);
        }

        return $this->storeFile($files, $path, $disk, $prefix);
    }

    /**
     * Store a file and return DB-ready metadata.
     */
    private function storeFile(UploadedFile $file, string $path, string $disk, ?string $prefix): array
    {
        try {
            // Build filename to match your first implementation
            $ext = $file->getClientOriginalExtension();
            $prefix = $prefix ?? ''; // allow null to skip prefix
            $generatedName = $prefix . now()->format('YmdHis') . '_' . Str::uuid() . ($ext ? ('.' . $ext) : '');

            // Ensure the directory exists (optional; Storage::put will create it anyway)
            if (!Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->makeDirectory($path);
            }

            // Store and get full stored path (dir + filename)
            $storedPath = $file->storeAs($path, $generatedName, $disk);
            if (!$storedPath) {
                throw new Exception("Failed to store file: {$file->getClientOriginalName()}");
            }

            // track for rollback
            $this->uploadedPaths[] = $storedPath;

            // Return **DB-ready** keys (match your controllers/DB)
            return [
                'file_name' => $generatedName,
                'file_path' => $storedPath,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),            // bytes
                'original_name' => $file->getClientOriginalName(),
                'extension'     => $ext,
                'disk'          => $disk,
            ];
        } catch (\Throwable $e) {
            throw new Exception("Upload error for file '{$file->getClientOriginalName()}': " . $e->getMessage());
        }
    }

    /**
     * Delete all uploaded files on failure.
     */
    public function rollbackUploads(string $disk = 'public'): void
    {
        foreach ($this->uploadedPaths as $path) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
        $this->uploadedPaths = [];
    }
}
