<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $primaryKey = 'comment_id';

    protected $fillable = [
        'cl_id',
        'strength',
        'weak',
    ];

    public function restriction()
    {
        return $this->belongsTo(ClassList::class);
    }

}
