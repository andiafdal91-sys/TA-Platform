<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasUuid;

    protected $fillable = [
        'type', 'reference_type', 'reference_id', 'recipient_id',
        'channel', 'scheduled_at', 'sent_at', 'status',
    ];

    protected $casts = ['scheduled_at' => 'datetime', 'sent_at' => 'datetime'];

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
