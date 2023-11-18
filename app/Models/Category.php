<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Category extends Model
{
    // use HasFactory;

    use SoftDeletes;

    protected $table = 'criteria';

    protected $primaryKey = 'criteria_id';

    protected $fillable = [
        'criteria',
        'recommendation',
        'suggestion',
    ];

    protected $dates = ['deleted_at'];

    public function questions()
{
    return $this->hasMany(Questionnaire::class, 'criteria_id');
}


}
