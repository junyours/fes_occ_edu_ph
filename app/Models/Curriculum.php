<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curriculum extends Model
{
    use HasFactory;

    protected $table = 'curriculum_level_list';

    protected $primaryKey = 'cl_id';

    protected $fillable = [
        'course_name',
        'year_level',
        'section',
    ];

    protected $dates = ['deleted_at'];

    public function yearlevel()
    {
        return $this->belongsTo(YearLevel::class, 'yl_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

}
