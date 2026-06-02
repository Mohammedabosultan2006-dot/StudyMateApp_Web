<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'subject',
        'description',
        'level',
        'meeting_place',
        'max_members',
        'creator_id',
    ];

    protected static function booted(): void
    {
        static::deleting(function (StudyGroup $group): void {
            if ($group->isForceDeleting()) {
                $group->sessions()->withTrashed()->forceDelete();
                $group->notes()->withTrashed()->forceDelete();
                $group->files()->withTrashed()->get()->each->forceDelete();

                return;
            }

            $group->sessions()->delete();
            $group->notes()->delete();
            $group->files()->delete();
        });

        static::restoring(function (StudyGroup $group): void {
            $group->sessions()->withTrashed()->restore();
            $group->notes()->withTrashed()->restore();
            $group->files()->withTrashed()->restore();
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function sessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function notes()
    {
        return $this->hasMany(StudyNote::class);
    }

    public function files()
    {
        return $this->hasMany(StudyFile::class);
    }

    public function hasMember(User $user): bool
    {
        return $this->members->contains($user) || $this->creator_id === $user->id;
    }
}
