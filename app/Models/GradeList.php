<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeList extends Model
{
    use HasFactory;

    protected $table = 'grade_list';

    protected $primaryKey = 'grade_id';

    protected $fillable = [
        'cl_id',
        'midterm',
        'final',
        'finalGrade',
        'remarks',
        'status',
        'verify',
        'deploy',
    ];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id');
    }

    public function classList()
    {
        return $this->belongsTo(ClassList::class, 'cl_id', 'cl_id');
    }

    public function grade()
    {
        return $this->belongsTo(RequestGrade::class, 'req_id');
    }
}
