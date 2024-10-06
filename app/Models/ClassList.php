<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassList extends Model
{
    use HasFactory;

    protected $table = 'class_list';

    protected $primaryKey = 'cl_id';

    protected $fillable = [
        'evaluation_id',
        'curriculum',
        'program',
        'major',
        'year_level',
        'section',
        'class_code',
        'faculty_id',
        'faculty',
        'faculty_email',
        'subject_code',
        'subject',
        'id_no',
        'stud_lastname',
        'stud_firstname',
        'stud_middlename',
        'gender',
        'contact_no',
        'email_add',
    ];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'cl_id', 'cl_id');
    }

    public function faculties()
    {
        return $this->hasMany(ClassList::class, 'faculty_id', 'id_number');
    }

    public function gradeList()
    {
        return $this->hasMany(GradeList::class, 'cl_id', 'cl_id');
    }
}
