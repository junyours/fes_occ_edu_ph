<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Schoolyear extends Model
{

    use HasFactory, SoftDeletes;
    
    protected $table = 'tbl_school_year';

    protected $primaryKey = 'school_yr_id';

    protected $fillable = [
        'school_yr',
    ];

    protected $dates = ['deleted_at'];
}
