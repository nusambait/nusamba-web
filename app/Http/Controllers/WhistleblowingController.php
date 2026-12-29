<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWhistleblowingReportRequest;
use App\Models\WhistleblowingReport;
use Illuminate\Http\RedirectResponse;

class WhistleblowingController extends Controller
{
    public function store(StoreWhistleblowingReportRequest $request): RedirectResponse
    {
        WhistleblowingReport::create($request->safe()->except(['consent', 'website']) + ['consent_at' => now()]);

        return redirect('/whistleblowing#block-9')->with('form_success', 'Terima kasih, laporan Anda sudah kami terima dan akan ditindaklanjuti secara rahasia.');
    }
}
