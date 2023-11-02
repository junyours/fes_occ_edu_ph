<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restriction extends Model
{
    use HasFactory;

    protected $table = 'restriction_list';

    protected $primaryKey = 'restriction_id';

    protected $fillable = [
        'evaluation',
        'student',
        'faculty',
        'subject',
    ];

    protected $dates = ['deleted_at'];

    public function faculty()
{
    return $this->belongsTo(Faculty::class, 'faculty_id');
}

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function student()
{
    return $this->belongsTo(Student::class, 'student_id');
}

    public function evaluation()
{
    return $this->belongsTo(Evaluation::class, 'evaluation_id');
}

}
