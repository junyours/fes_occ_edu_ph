<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectLoad extends Model
{
    use HasFactory;

    protected $table = 'tbl_instructor_load';

    public function instructor()
    {
        return $this->belongsTo(Faculty::class, 'instructor_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
}
