<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionSegment extends Model
{
    protected $fillable = ['questionnaire_id', 'name', 'description', 'order'];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'segment_id')->orderBy('order');
    }
}
