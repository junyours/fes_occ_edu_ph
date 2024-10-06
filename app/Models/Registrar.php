<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Registrar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'registrar';

    protected $primaryKey = 'reg_id';

    protected $fillable = [
        'reg_firstname',
        'reg_middlename',
        'reg_lastname',
        'user_id'
    ];

    protected $dates = ['deleted_at'];

    public function user()
{
    return $this->belongsTo(User::class);
}
}
