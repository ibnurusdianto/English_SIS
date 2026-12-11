<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MemberImportTemplateExport;
use App\Exports\StudentImportTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportExcelRequest;
use App\Services\ExcelImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImportController extends Controller
{
    public function __construct(
        private readonly ExcelImportService $importService,
    ) {}

    public function index(): View
    {
        Gate::authorize('manage-students');

        return view('admin.imports.index', [
            'importReport' => session('import_report'),
        ]);
    }

    public function template(string $type): BinaryFileResponse
    {
        Gate::authorize('manage-students');
        abort_unless(in_array($type, ['students', 'members'], true), 404);

        if ($type === 'members') {
            return Excel::download(new MemberImportTemplateExport, 'template-import-anggota-perpustakaan.xlsx');
        }

        return Excel::download(new StudentImportTemplateExport, 'template-import-siswa.xlsx');
    }

    public function store(ImportExcelRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $report = $this->importService->import(
            $request->string('type')->toString(),
            $request->file('file'),
            $actor
        );

        $summary = "Import selesai: {$report['imported']} data berhasil ditambahkan, {$report['skipped']} baris dilewati.";

        return back()
            ->with($report['imported'] > 0 ? 'success' : 'error', $summary)
            ->with('import_report', $report);
    }
}
