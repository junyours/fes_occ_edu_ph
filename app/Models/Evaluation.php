<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'evaluation';

    protected $primaryKey = 'evaluation_id';

    protected $fillable = [
        'school_year',
        'semester',
        'eval_edate',	
        'grade_edate',	
        'status',
        'statuspub',
        'r_status',
        'r_pub',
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


    public static function updateStatusBasedOnDate()
    {
        // Get the current date and time
        $currentDateTime = Carbon::now();

        // Find records where the eval_edate is less than or equal to the current date and time
        $recordsToUpdate = self::where('eval_edate', '<=', $currentDateTime)->get();

        // Loop through each record and update the status
        foreach ($recordsToUpdate as $record) {
            // You can adjust the condition based on your requirements
            if ($record->eval_edate <= $currentDateTime) {
                // Update the status to 'expired'
                $record->update(['status' => 0]); // Assuming 0 means 'Inactive'
            }
        }
    }


    


}
