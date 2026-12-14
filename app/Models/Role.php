<?php

namespace App\Models;

use App\RoleLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Role extends Model
{
    use LogsActivity;

    protected $fillable = [
        'id',
        'name',
    ];

    protected $hidden = [
        'parent_id',
        'created_at',
        'updated_at',
    ];

    public $incrementing = false;

    protected $keyType = 'int';

    protected function casts(): array
    {
        return [
            'id' => RoleLevel::class,
            'parent_id' => RoleLevel::class,
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function withParents(): Role
    {
        $role = $this->replicate();
        $currentNode = &$role;
        $ancestor = $this->parent;

        while ($ancestor != null) {
            $currentNode['parent'] = $ancestor;
            $currentNode = &$currentNode['parent'];
            $ancestor = $ancestor->parent;
        }

        return $role;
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
