<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhClassList extends Model
{
    use HasFactory;

    protected $table = 'ph_classlist';

    protected $primaryKey = 'ph_evalid';

    protected $fillable = [
        'ph_evalid',
        'program',
        'major',
        'year_level',
        'section',
        'faculty_id',
        'faculty',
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

    public function ph_class_list()
    {
        return $this->belongsTo(PhSchoolYr::class, 'ph_evalid');
    }

}
