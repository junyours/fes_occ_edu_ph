<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurriSubject extends Model
{
    use HasFactory;

    protected $table = 'curriculum_subject';

    protected $primaryKey = 'cs_id';

    protected $fillable = [
        'curriculum_id',
        'semester',
        'yearlevel',
        'requisite_id',
    ];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Prerequisite::class, 'curriculum_subject', 'cs_id', 'requisite_id');
    }
}
