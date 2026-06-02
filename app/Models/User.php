<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function createdStudyGroups()
    {
        return $this->hasMany(StudyGroup::class, 'creator_id');
    }

    public function studyGroups()
    {
        return $this->belongsToMany(StudyGroup::class)->withTimestamps();
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class, 'creator_id');
    }

    public function studyNotes()
    {
        return $this->hasMany(StudyNote::class);
    }

    public function studyFiles()
    {
        return $this->hasMany(StudyFile::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
