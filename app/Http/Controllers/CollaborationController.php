<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCollaborationRequest;
use App\Models\CollaborationInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class CollaborationController extends Controller
{
    public function store(StoreCollaborationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            CollaborationInquiry::query()->create($validated);
        } catch (Throwable $exception) {
            Log::warning('Collaboration inquiry database store skipped; logged payload for follow-up.', [
                'error' => $exception->getMessage(),
                'inquiry' => $validated,
            ]);
        }

        return back()->with('collaboration_success', 'Terima kasih! Pesan kolaborasi Anda telah kami terima. Tim AGRONEX REGEN akan menghubungi Anda segera melalui email atau WhatsApp.');
    }
}
