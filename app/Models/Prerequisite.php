<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prerequisite extends Model
{
    use HasFactory;

    protected $table = 'prerequisite';

    protected $primaryKey = 'requisite_id';

    protected $fillable = [
        'requisite_id',
        'subject_code',
        'subject',
        'program',
        'units',
        'pre_requisite',
        
    ];


}
