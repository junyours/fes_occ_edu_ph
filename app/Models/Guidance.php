<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guidance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'guidance';

    protected $primaryKey = 'gc_id';

    protected $fillable = [
        'gc_firstname',
        'gc_middlename',
        'gc_lastname',
        'user_id'
    ];

    protected $dates = ['deleted_at'];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
