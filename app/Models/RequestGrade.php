<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestGrade extends Model
{
    use HasFactory;

    protected $table = 'request_grade';

    protected $primaryKey = 'req_id';

    protected $fillable = [
        'status',
        'approve',
        'change',
        'reason',
    ];
}
