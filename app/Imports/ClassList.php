<?php

namespace App\Imports;

use App\ClassList; // Replace with the correct namespace for your ClassList model
use Maatwebsite\Excel\Concerns\ToModel;
use PhpOffice\PhpSpreadsheet\Worksheet\Row;

class ClassName implements ToModel
{
    public function model(array $row)
    {
        $evaluationId = request()->input('evaluation_id');

        return new ClassList([
            'program' => $row['0'],
            'year_level' => $row['1'],
            'section' => $row['2'],
            'faculty' => $row['3'],
            'subject' => $row['4'],
            'id_no' => $row['5'],
            'stud_lastname' => $row['6'],
            'stud_firstname' => $row['7'],
            'stud_middlename' => $row['8'],
            'gender' => $row['9'],
            'contact_no' => $row['10'],
            'email_add' => $row['11'],
        ]);
    }
}
