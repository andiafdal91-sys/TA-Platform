<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    use HasUuid;

    protected $table = 'notifications';

    protected $fillable = ['user_id', 'title', 'message', 'type', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
