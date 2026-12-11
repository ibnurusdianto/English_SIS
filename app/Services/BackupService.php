<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupService
{
    public function diskName(): string
    {
        $disks = config('backup.backup.destination.disks', ['local']);

        return (string) ($disks[0] ?? 'local');
    }

    public function backupDirectory(): string
    {
        return (string) config('backup.backup.name', config('app.name', 'laravel-backup'));
    }

    public function listBackups(): Collection
    {
        $disk = Storage::disk($this->diskName());
        $dir = $this->backupDirectory();

        if (! $disk->exists($dir)) {
            return collect();
        }

        return collect($disk->files($dir))
            ->filter(fn (string $path): bool => str_ends_with($path, '.zip'))
            ->map(function (string $path) use ($disk): array {
                return [
                    'name' => basename($path),
                    'path' => $path,
                    'size_kb' => round($disk->size($path) / 1024, 2),
                    'last_modified' => Carbon::createFromTimestamp($disk->lastModified($path)),
                ];
            })
            ->sortByDesc(fn (array $item) => $item['last_modified']->timestamp)
            ->values();
    }

    public function download(string $filename): StreamedResponse
    {
        $safeName = basename($filename);
        $path = $this->backupDirectory().'/'.$safeName;
        $disk = Storage::disk($this->diskName());

        abort_unless($disk->exists($path), 404, 'File backup tidak ditemukan.');

        return $disk->download($path, $safeName);
    }

    public function delete(string $filename): void
    {
        $safeName = basename($filename);
        $path = $this->backupDirectory().'/'.$safeName;
        $disk = Storage::disk($this->diskName());

        abort_unless($disk->exists($path), 404, 'File backup tidak ditemukan.');

        $disk->delete($path);
    }
}
