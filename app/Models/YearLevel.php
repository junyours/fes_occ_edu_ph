<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class YearLevel extends Model
{

    use HasFactory, SoftDeletes;
    
    protected $table = 'year_level';

    protected $primaryKey = 'yl_id';

    protected $fillable = [
        'year_level',
    ];

    protected $dates = ['deleted_at'];
}
