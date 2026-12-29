<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;

class JobApplicationController extends Controller
{
    public function store(StoreJobApplicationRequest $request): RedirectResponse
    {
        $job = JobPosting::query()->open()->findOrFail($request->integer('job_posting_id'));

        // Private disk: applicants' IDs and CVs are served only through the admin panel.
        $paths = collect($request->file('documents', []))
            ->map(fn ($file) => $file->store('applications', 'local'))->all();

        JobApplication::create($request->safe()->only(['full_name', 'birth_info', 'email', 'phone', 'location', 'education', 'experience', 'about']) + [
            'job_posting_id' => $job->id,
            'position_title' => $job->title,
            'documents' => $paths,
            'consent_at' => now(),
        ]);

        return redirect('/karir#lamar')->with('form_success', 'Lamaran Anda sudah kami terima. Tim HR akan menghubungi Anda jika sesuai.');
    }
}
