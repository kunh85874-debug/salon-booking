<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const STATUSES = ['pending', 'done', 'cancelled'];

    protected $fillable = [
        'client_id', 'service_id', 'appointment_date',
        'appointment_time', 'status', 'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** "HH:MM" for display and for <input type="time"> */
    public function getTimeShortAttribute(): string
    {
        return substr($this->appointment_time, 0, 5);
    }
}
