<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Evaluation;
use App\Models\RequestGrade;

class UpdateRequestGradeCommand extends Command
{
    protected $signature = 'grades:update';

    protected $description = 'Update request_grade table based on evaluation grade_edate';


    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Get evaluations with expired grade_edate
        $expiredEvaluations = Evaluation::where('grade_edate', '<', now())->get();

        foreach ($expiredEvaluations as $evaluation) {
            // Update request_grade table
            RequestGrade::where('change', 1)->where('created_at', '<', $evaluation->grade_edate)->update(['change' => 0]);
        }

        $this->info('Request grades updated successfully.');
    }
    
}
