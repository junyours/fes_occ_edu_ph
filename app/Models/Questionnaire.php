<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Questionnaire extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'questions';

    protected $primaryKey = 'question_id';

    protected $fillable = [
        'criteria',
        'question',
    ];

    protected $dates = ['deleted_at'];

    public function criteria()
    {
        return $this->belongsTo(Category::class, 'criteria_id');
    }


}
