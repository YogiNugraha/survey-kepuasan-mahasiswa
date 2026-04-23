<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionTarget extends Model
{
    protected $fillable = ['question_id', 'study_program_id'];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }
}
