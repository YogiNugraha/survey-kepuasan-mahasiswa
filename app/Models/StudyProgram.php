<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    protected $fillable = ['faculty_id', 'code', 'short_name', 'name'];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }
}
