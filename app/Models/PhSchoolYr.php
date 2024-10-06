<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhSchoolYr extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'ph_evaluation';

    protected $primaryKey = 'ph_evalid';

    protected $fillable = [
        'school_year',
        'semester',
    ];

    protected $dates = ['deleted_at']; 
}
