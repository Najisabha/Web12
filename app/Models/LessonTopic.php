<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LessonTopic extends Model
{
    use SoftDeletes;

    protected $fillable = ['lesson_slug', 'slug', 'position', 'title', 'page', 'paragraphs', 'code', 'result', 'review', 'takeaway', 'knowledge_check', 'walkthrough'];

    protected function casts(): array
    {
        return ['paragraphs' => 'array', 'review' => 'array', 'knowledge_check' => 'array', 'walkthrough' => 'array'];
    }
}
