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
        'program',
        'year_level',
        'section',
        'faculty',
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

    
}
