<?php

namespace App\Http\Requests;

use App\Models\WhistleblowingReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWhistleblowingReportRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $yesNo = ['Ya', 'Tidak'];
        $yesNoUnknown = ['Ya', 'Tidak', 'Tidak Tahu'];

        return [
            'consent' => ['accepted'],
            'reported_name' => ['required', 'string', 'max:190'],
            'work_unit' => ['nullable', 'string', 'max:190'],
            'location' => ['nullable', 'string', 'max:190'],
            'city' => ['nullable', 'string', 'max:120'],
            'reporter_name' => ['nullable', 'string', 'max:120'],
            'reporter_phone' => ['nullable', 'string', 'max:40'],
            'reporter_email' => ['nullable', 'email', 'max:190'],
            'contact_time' => ['nullable', 'string', 'max:190'],
            'contact_method' => ['required', Rule::in(WhistleblowingReport::CONTACT_METHODS)],
            'violation_type' => ['required', Rule::in(WhistleblowingReport::VIOLATION_TYPES)],
            'certainty' => ['required', Rule::in(WhistleblowingReport::CERTAINTY_LEVELS)],
            'occurred_when' => ['nullable', 'string', 'max:190'],
            'occurred_where' => ['nullable', 'string', 'max:5000'],
            'involved_parties' => ['nullable', 'string', 'max:5000'],
            'potential_loss' => ['nullable', 'string', 'max:5000'],
            'will_recur' => ['nullable', Rule::in($yesNoUnknown)],
            'reported_to_superior' => ['required', Rule::in($yesNo)],
            'other_witnesses' => ['nullable', Rule::in($yesNoUnknown)],
            'has_evidence' => ['required', Rule::in($yesNo)],
            'additional_info' => ['nullable', 'string', 'max:5000'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'consent' => 'persetujuan ketentuan',
            'reported_name' => 'nama yang dilaporkan',
            'reporter_email' => 'alamat e-mail',
            'contact_method' => 'cara berkomunikasi',
            'violation_type' => 'pelanggaran yang dilaporkan',
            'certainty' => 'tingkat kepastian',
            'reported_to_superior' => 'laporan kepada atasan',
            'has_evidence' => 'bukti fisik',
        ];
    }
}
