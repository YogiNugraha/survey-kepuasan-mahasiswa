<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = ['code', 'short_name', 'name'];

    public function studyPrograms()
    {
        return $this->hasMany(StudyProgram::class);
    }
}
