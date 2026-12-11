<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BackupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BackupController extends Controller
{
    public function __construct(
        private readonly BackupService $backupService,
    ) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('manage-backups') ?? false, 403);

        return view('admin.backups.index', [
            'backups' => $this->backupService->listBackups(),
            'retentionDays' => (int) config('backup.cleanup.default_strategy.keep_all_backups_for_days', 14),
        ]);
    }

    public function run(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->can('manage-backups') ?? false, 403);

        try {
            Artisan::call('backup:run');

            return back()->with('success', 'Backup database dan file berhasil dijalankan.');
        } catch (Throwable $exception) {
            return back()->with('error', 'Backup gagal dijalankan: '.$exception->getMessage());
        }
    }

    public function download(Request $request, string $filename): StreamedResponse
    {
        abort_unless($request->user()?->can('manage-backups') ?? false, 403);

        return $this->backupService->download($filename);
    }

    public function destroy(Request $request, string $filename): RedirectResponse
    {
        abort_unless($request->user()?->can('manage-backups') ?? false, 403);

        $this->backupService->delete($filename);

        return back()->with('success', 'File backup berhasil dihapus.');
    }
}
