<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $guarded = [];
    protected $casts = ['joined_at' => 'date'];

    public const STATUSES = ['active' => 'Aktif', 'probation' => 'Masa Percobaan', 'end_date' => 'Kontrak Berakhir', 'intern' => 'Magang'];
    public const LOCATIONS = ['Mataram', 'Jakarta', 'Bandung', 'Surabaya', 'Denpasar'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
