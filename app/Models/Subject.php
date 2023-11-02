<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Subject extends Model
{

    use HasFactory, SoftDeletes;


    protected $table = 'subjects';

    protected $primaryKey = 'subject_id';

    protected $fillable = [
        'subject_code',
        'subject_name',
        'course_name',
        'semester',
        'year_level',
    ];

    public function yearlevel()
{
    return $this->belongsTo(YearLevel::class, 'yl_id');
}

public function restrictions()
{
    return $this->hasMany(Restriction::class, 'subject_id');
}

public function faculty()
{
    return $this->belongsTo(Faculty::class);
}

// public function students()
//     {
//         return $this->belongsToMany(Student::class, 'restriction_list', 'subject_id', 'student_id');
//     }

    protected $dates = ['deleted_at'];
}
