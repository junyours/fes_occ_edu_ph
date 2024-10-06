@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">
<div class="container-fluid py-4">
    <div id="printableArea">
        <div class="col-12" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                    <!-- Logo on the left side -->
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                    <div style="flex-direction: column;">
                        <h6>OPOL COMMUNITY COLLEGE</h6>
                        <h6 style="margin-left: 25px;">Opol, Misamis Oriental</h6>
                        <h6 style="margin-left: 7px;">OFFICE OF THE REGISTRAR</h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12" style="margin-top: 10px;">
            <div class="card mb-4" style="text-align: center;">
                <h5 style="margin-top: 10px;">SEMESTRAL REPORT CARD</h5>
            </div>
        </div>
        <div class="col-12" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                    <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                        <h6>Student ID Number:</h6>
                        <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->id_no }}</u></span>
                    </div>
                    <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                        <h6>Student Name:</h6>
                        <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{ $info->stud_lastname }} {{ $info->stud_firstname }} {{ $info->stud_middlename }}</u></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" style="margin-top: 10px;">
            <div class="card mb-4" style="text-align: center; padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Course - Year:</h6>
                    @if(isset($data) && $data->isNotEmpty())
                        <span><u>{{ $data->first()->program }} - {{ $data->first()->year_level }}</u></span>
                    @endif
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>School Year - Semester:</h6>
                    @if(isset($data) && $data->isNotEmpty())
                        <span><u>{{ $data->first()->school_year }} - {{ $data->first()->semester }}</u></span>
                        @endif
                </div>
            </div>
                <hr>
                <div class="table-container">
                <table class="table table-bordered" id="table" style="width: 100%">
                    <thead>
                        <tr>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Instructor</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Descriptive Title</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Midterm Grade</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Final Grade</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Cumulative Grade</th>
                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $subject)
                            <tr>
                                <td class="text-center">{{ $subject->faculty }}</td>
                                <td class="text-center">{{ $subject->subject_code }}</td>
                                <td class="text-center">{{ $subject->subject }}</td>
                                @if($subject->deploy == 1)
                                    <td class="text-center" style="color: {{ (float)$subject->midterm === 0.0 ? 'red' : ((float)$subject->midterm < 3.1 ? 'green' : 'red') }}">@if($subject->midterm !== null) {{ number_format(floatval($subject->midterm), 1) }} @else - @endif</td>
                                    <td style="color: {{ (float)$subject->final === 0.0 ? 'red' : ((float)$subject->final < 3.1 ? 'green' : 'red') }}">@if ($subject->final !== null ) {{ number_format($subject->final, 1) }}@else - @endif</td>
                                    <td style="color: {{ (float)$subject->average_grade === 0.0 ? 'red' : ((float)$subject->average_grade < 3.1 ? 'green' : 'red') }}">
                                        @if ($subject->average_grade == 0.0)
                                            Dropped
                                        @elseif ($subject->final !== null )
                                            {{ number_format((float)$subject->average_grade, 1) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="{{ $subject->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                                        {{ $subject->passOrFail }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
