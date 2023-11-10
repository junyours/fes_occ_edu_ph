<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestList extends Model
{
    use HasFactory;

    protected $table = 'eval_question';

    protected $primaryKey = 'eq_id';

    protected $fillable = [
        'question_id',
        'question',
        'criteria_id',
        'criteria',
        'evaluation_id',
        'school_year',
        'semester',
        'status'
    ];


    protected $dates = ['deleted_at'];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id', 'evaluation_id');
    }

    public function question()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Category::class, 'criteria_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id', 'question_id');
    }
}
