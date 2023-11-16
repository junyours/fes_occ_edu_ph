<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'evaluation';

    protected $primaryKey = 'evaluation_id';

    protected $fillable = [
        'school_year',
        'semester',
        'filename',
        'status',
        'statuspub',
    ];

    protected $dates = ['deleted_at']; 

    public function question()
    {
        return $this->hasMany(QuestList::class, 'evaluation_id', 'evaluation_id');
    }

    public function evaluation()
    {
        return $this->hasOne(QuestList::class, 'evaluation_id', 'evaluation_id');
    }

    public function filename()
    {
        return $this->hasOne(Filename::class, 'evaluation_id');
    }

}
