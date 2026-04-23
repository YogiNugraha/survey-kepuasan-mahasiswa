<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    protected $fillable = ['title', 'description', 'slug', 'start_date', 'end_date', 'is_published'];

    public function segments()
    {
        return $this->hasMany(QuestionSegment::class)->orderBy('order');
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
