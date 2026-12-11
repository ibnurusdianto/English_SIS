<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendWhatsAppRequest;
use App\Jobs\SendWhatsAppMessageJob;
use App\Models\Guardian;
use App\Models\WhatsAppLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class WhatsAppController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-settings');

        return view('admin.whatsapp.index', [
            'driver' => (string) config('library.whatsapp_driver', 'log'),
            'logs' => WhatsAppLog::query()->with('sender')->latest('id')->paginate(15),
            'guardians' => Guardian::query()->with('user')->whereNotNull('phone')->orderBy('id')->get(),
        ]);
    }

    public function send(SendWhatsAppRequest $request): RedirectResponse
    {

        $actor = $request->user();
        $validated = $request->validated();

        $log = WhatsAppLog::query()->create([
            'recipient' => $validated['recipient'],
            'message' => $validated['message'],
            'driver' => (string) config('library.whatsapp_driver', 'log'),
            'status' => 'queued',
            'context' => ['source' => 'admin_manual'],
            'sent_by' => $actor->id,
        ]);

        SendWhatsAppMessageJob::dispatch($log->id);

        activity()
            ->causedBy($actor)
            ->performedOn($log)
            ->log("Mengirim notifikasi WhatsApp antrean ke {$log->recipient}");

        return back()->with('success', 'Pesan WhatsApp dimasukkan ke antrean pengiriman.');
    }
}
