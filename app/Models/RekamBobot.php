<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamBobot extends Model
{
    protected $fillable = [
        'domba_id',
        'bobot',
        'tanggal_ukur',
        'kondisi_kesehatan',
        'pemberian_pakan'
    ];

    protected $casts = [
        'tanggal_ukur' => 'date',
        'bobot' => 'decimal:2'
    ];

    public function domba(): BelongsTo
    {
        return $this->belongsTo(Domba::class);
    }
}