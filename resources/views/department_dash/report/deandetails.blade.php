@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/result.css') }}">

<div class="container-fluid py-4">
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="logo" style="display: flex; align-items: center; justify-content: center;">
                <!-- Logo on the left side -->
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Description" style="width: 80px; height: auto; margin-right: 10px;">
                <div style="flex-direction: column;">
                    <h6 style="margin-left: 7px;">Republic of the Philippines</h6>
                    <h6>OPOL COMMUNITY COLLEGE</h6>
                    <h6 style="margin-left: 25px;">Opol, Misamis Oriental</h6>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="text-align: center;">
            <h5 style="margin-top: 10px;">DETAILS FOR DEAN'S LISTER</h5>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Semester:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{$info->semester}}</u></span>
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>School Year:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{$info->school_year}}</u></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card_header" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Name:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{$info->stud_lastname}}, {{$info->stud_firstname}} {{$info->stud_middlename}}</u></span>
                </div>
                <div class="detail-item" style="display: flex; align-items: center; margin-right: 20px;">
                    <h6>Program & Year:</h6>
                    <span style="margin-left: 10px; margin-bottom: 0px;"><u>{{$info->program}} - {{$info->year_level}}</u></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Course Code</th>
                                <th scope="col">Course Description</th>
                                <th scope="col">Grade</th>
                                <th scope="col">Instructor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deanDetail as $student)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $student->subject_code }}</td>
                                    <td>{{ $student->subject }}</td>
                                    <td class="text-center">@if($student->final !== null) {{ number_format($student->average_grade, 1) }} @else - @endif</td>
                                    <td>{{ $student->faculty }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


@endsection

@section('scripts')
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
