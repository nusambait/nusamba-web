<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->safe()->only(['name', 'email', 'message']) + ['ip' => $request->ip()]);

        return redirect('/kontak#block-4')->with('form_success', 'Terima kasih, pesan Anda sudah kami terima.');
    }
}
