<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mis extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mis';

    protected $primaryKey = 'mis_id';

    protected $fillable = [
        'mis_firstname',
        'mis_middlename',
        'mis_lastname',
        'user_id',
    ];

    protected $dates = ['deleted_at'];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
