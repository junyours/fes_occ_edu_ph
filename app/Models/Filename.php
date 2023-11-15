<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filename extends Model
{
    use HasFactory;

    protected $table = 'filename';

    protected $primaryKey = 'file_id';

    protected $fillable = [
        'evaluation_id',
        'filename',
    ];

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id');
    }

}
