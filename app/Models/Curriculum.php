<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curriculum extends Model
{
    use HasFactory;

    protected $table = 'curriculum';

    protected $primaryKey = 'curruculum_id';

    protected $fillable = [
        'name',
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
