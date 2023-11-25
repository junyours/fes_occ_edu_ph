@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">


<div class="container-fluid py-4">
<form action="{{ route('student_list', ['sy' => $sy, 'sem' => $sem]) }}" method="GET" class="my-3">
    <div class="row align-items-center">
        <div class="col-md-3" style="margin-left: 20px;">
            <select name="course" id="course" class="form-control">
                <option value="">Select Course</option>
                @foreach($courses as $courseOption)
                    <option value="{{ $courseOption }}" {{ isset($course) && $course == $courseOption ? 'selected' : '' }}>{{ $courseOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-outline-primary" style="margin-top: 2px; margin-left: 0px;">Filter</button>
        </div>
    </div>
</form>

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Student List</h6> 
            <h6>SY: {{ $sy }} - {{ $sem }} Semester</h6>
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table table-hover" id="table" style="width: 100%">
                <thead>
                    <tr>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student ID</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Email</th>
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                    </tr>
                </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                        <th scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</th>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $student->id_no }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $student->stud_lastname }}, {{ $student->stud_firstname }} {{ $student->stud_middlename }}</td>
                        <td class="text-center text-lowercase text-secondary text-s font-weight-bold">{{ $student->email_add }}</td>
                        <td class="text-center text-secondary text-s font-weight-bold">{{ $student->program }}</td>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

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