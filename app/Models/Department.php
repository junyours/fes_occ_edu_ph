<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'department_head';

    protected $primaryKey = 'dh_id';

    protected $fillable = [
        'dh_firstname',
        'dh_middlename',
        'dh_lastname',
        'email',
        'user_id',
        'department'
    ];

    protected $dates = ['deleted_at'];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
