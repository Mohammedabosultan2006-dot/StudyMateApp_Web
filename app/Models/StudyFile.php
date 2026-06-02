<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class StudyFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'study_group_id',
        'user_id',
        'title',
        'original_name',
        'path',
        'mime_type',
        'size',
    ];

    protected static function booted(): void
    {
        static::forceDeleted(function (StudyFile $file): void {
            Storage::disk('local')->delete($file->path);
        });
    }

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'study_group_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formattedSize(): string
    {
        if ($this->size >= 1024 * 1024) {
            return number_format($this->size / 1024 / 1024, 1).' م.ب';
        }

        return number_format(max($this->size, 1) / 1024, 1).' ك.ب';
    }
}
