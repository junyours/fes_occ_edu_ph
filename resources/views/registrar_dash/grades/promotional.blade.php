@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">

<div class="container-fluid py-4">
    <div class="col-4" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>School Year and Semester</h6>
            </div>
            <form action="{{ route('promotionalpost') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="schoolYear">School Year</label>
                        <select class="form-control" id="schoolYear" name="schoolYear" required>
                            @php
                                $uniqueYears = $schoolyr->unique('school_year');
                            @endphp
                            @foreach($uniqueYears as $sy)
                                <option value="{{ $sy->school_year }}">{{ $sy->school_year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester" required>
                            @php
                                $uniqueSem = $schoolyr->unique('semester');
                            @endphp
                            @foreach($uniqueSem as $sy)
                                <option value="{{ $sy->semester }}">{{ $sy->semester }} Semester</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    <h6>School Year: {{ session('selected_school_year') }}</h6>
                    <h6>Semester: {{ session('selected_semester') }}</h6>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
    <div class="col-12" style="margin-top: 30px;">

        <div class="card mb-4" style="padding: 15px;">
        <div class="card-header " style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <h6>Promotional Report</h6>
            <a href="{{ route('export.excel') }}" class="btn btn-outline-primary btn-sm btn-rounded">Export to Excel</a>
        </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Program Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Major</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Year Level</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">ID Number</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Last Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">First Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Middle Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" rowspan="2">Gender</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" colspan="4">Subjects and Grades</th>
                            </tr>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Subject Code</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Subject</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Grade</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                        @php
                            $prev_student_id = null;
                        @endphp
                        @foreach($results as $key => $pro)
                            <tr>
                                @if ($rowspan[$key])
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->program }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->major }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->year_level }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->id_no }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->stud_lastname }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->stud_firstname }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->stud_middlename }}</td>
                                    <td rowspan="{{ $rowspan[$key] }}">{{ $pro->gender }}</td>
                                @endif
                                <td>{{ $pro->subject_code }}</td>
                                <td>{{ $pro->subject }}</td>
                                <td>
                                    @if ($pro->average_grade == 0.0)
                                       <span style="color: red;">Dropped</span>
                                    @elseif($pro->average_grade < 3.1)
                                        <span style="color: green;">{{ number_format($pro->average_grade, 1) }} </span>
                                    @endif
                                </td>
                                <td class="{{ $pro->passOrFail == 'Passed' ? 'text-success' : 'text-danger' }}">
                                    {{ $pro->passOrFail }}
                                </td>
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

@section('scripts')
<!-- DataTables Script -->
<!-- Include DataTables JavaScript -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});
</script>
@endsection
