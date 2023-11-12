<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sentiment extends Model
{
    use HasFactory;

    protected $table = 'sentiment';

    protected $primaryKey = 'sentiment_id';

    protected $fillable = [
        'word',
        'sentiment',
        'comment_id'
    ];

    public function comment()
{
    return $this->belongsTo(Comment::class, 'comment_id');
}


}
