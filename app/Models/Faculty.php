<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty_list';

    protected $primaryKey = 'faculty_id';

    protected $fillable = [
        'fac_firstname',
        'fac_lastname',
        'fac_middlename',
        'email',
        'gender',
        'department',
    ];

    protected $dates = ['deleted_at'];

    public function department()
{
    return $this->belongsTo(Department::class, 'department_id');
}

// public function subjects()
//     {
//         return $this->hasManyThrough(
//             Subject::class,
//             Restriction::class,
//             'faculty_id', // Foreign key on the restriction_list table that links to faculty_list
//             'subject_id', // Foreign key on the subjects table
//             'faculty_id', // Local key on the faculty_list table
//             'subject_id' // Local key on the restriction_list table
//         );
//     }

//     public function restrictions()
// {
//     return $this->hasMany(Restriction::class, 'faculty_id');
// }
    
}
