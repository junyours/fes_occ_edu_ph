<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'student_list';

    protected $primaryKey = 'student_id';

    protected $fillable = [
        'stud_firstname',
        'stud_middlename',
        'stud_lastname',
        'email',
        'password',
        'cl_id',
        'user_id',
    ];

    public function curriculum()
{
    return $this->belongsTo(Curriculum::class, 'cl_id');
}

    public function user()
{
    return $this->belongsTo(User::class);
}

    public function restrictions()
    {
        return $this->hasMany(Restriction::class, 'student_id');
    }

    public function evaluations()
{
    return $this->hasMany(Restriction::class, 'student_id')
        ->select('evaluation_id')
        ->distinct()
        ->with('evaluation.semester');
}

}
