<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyResource extends Model
{
    protected $fillable = ['unit', 'title', 'description', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'size' => 'integer'];
    }
}
