<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['segment_id', 'question_text', 'help_text', 'placeholder', 'type', 'is_required', 'order'];

    public function segment()
    {
        return $this->belongsTo(QuestionSegment::class, 'segment_id');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function targets()
    {
        return $this->hasMany(QuestionTarget::class);
    }
}
