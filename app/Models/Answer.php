<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $table = 'answers';

    protected $primaryKey = 'answer_id';

    protected $fillable = [
        'cl_id',
        'question_id',
        'answer',
        'transaction_number',
    ];

    public function restriction()
    {
        return $this->belongsTo(ClassList::class);
    }

    public function question()
    {
        return $this->belongsTo(QuestList::class);
    }


    public function classList()
    {
        return $this->belongsTo(ClassList::class, 'cl_id', 'cl_id');
    }

}
