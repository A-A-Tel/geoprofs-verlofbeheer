<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class UserSetting extends Model
{
    use LogsActivity;

    protected $hidden = [
        'id',
        'two_factor_enabled',
        'user_id',
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'notification_sound',
    ];

    protected function casts(): array
    {
        return [
            'notification_sound' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logExcept(['id', 'created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}
