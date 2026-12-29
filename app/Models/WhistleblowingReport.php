<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhistleblowingReport extends Model
{
    public const CONTACT_METHODS = ['Telepon', 'WhatsApp', 'Email', 'Tidak Perlu Dihubungi'];

    public const VIOLATION_TYPES = ['Kecurangan (Fraud)', 'Korupsi / Suap / Gratifikasi', 'Penyalahgunaan Wewenang', 'Pelanggaran Kode Etik', 'Lainnya'];

    public const CERTAINTY_LEVELS = ['Sangat Yakin / Memiliki Bukti', 'Kecurigaan Serius', 'Informasi Awal'];

    public const STATUSES = ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'diabaikan' => 'Diabaikan'];

    protected $guarded = [];

    protected $casts = ['consent_at' => 'datetime', 'read_at' => 'datetime'];
}
