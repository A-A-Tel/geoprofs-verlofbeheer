<?php

namespace App\Models;

use App\LeaveStatus;
use App\RoleLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Leave extends Model
{
    use LogsActivity;
    use SoftDeletes;

    protected $fillable = [
        'reason',
        'start_on',
        'end_on',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => LeaveStatus::class,
            'start_on' => 'date',
            'end_on' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function getAmountOfDays(): int
    {
        if ($this->end_on == null) {
            return 1;
        }

        return (int) $this->start_on->diffInDays($this->end_on) + 1;
    }

    public function isAtDepartmentStep(): bool
    {
        return match ($this->status) {
            LeaveStatus::Forwarded => true,
            LeaveStatus::Created => ! $this->hasAvailableSupervisor(),
            default => false,
        };
    }

    private function hasAvailableSupervisor(): bool
    {
        $supervisor = $this->supervisor;

        return $supervisor !== null
            && $supervisor->role_id === RoleLevel::Manager
            && ! $supervisor->isOffToday();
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
