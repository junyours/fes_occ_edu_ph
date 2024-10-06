@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">
<div class="container-fluid py-4">

<div class="d-flex justify-content-end">
    {{-- <button type="button" class="btn btn-rounded btn-success" style="margin-bottom: 20px; margin-right: 20px;">
        Activated
    </button> --}}
    <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;"
        data-toggle="modal" data-target="#assign">
        <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
        Assign Subject
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success" id="success-alert">
        {{ session('success') }}
    </div>
@endif

<!-- Show error message -->
@if(session('error'))
    <div class="alert alert-danger" id="error-alert">
        {{ session('error') }}
    </div>
@endif

<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <h5 style="margin-top: 10px; text-align: center;">Curriculum: {{ $name }}</h5>
    </div>
</div>

@php
$groupedSubjects = $curriculumSubjects->groupBy(['yearlevel', 'semester']);
@endphp

@foreach($groupedSubjects as $yearlevel => $semesters)
    @foreach($semesters as $semester => $subject)
        <div class="col-12">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                    <h6>{{ ucfirst($yearlevel) }} Year - {{ ucfirst($semester) }} Semester</h6>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Subject Code</th>
                            <th scope="col">Subject Title</th>
                            <th scope="col">Units</th>
                            <th scope="col">Pre-requisite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $totalUnits = 0;
                        @endphp
                        @foreach($subject as $index => $list)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $list->subject_code }}</td>
                                <td>{{ $list->subject }}</td>
                                <td>{{ $list->units }}</td>
                                <td>{{ $list->pre_requisite }}</td>
                            </tr>
                            @php
                            $totalUnits += $list->units;
                            @endphp
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-right" style="font-weight: bold; font-style: italic;">Total Units</td>
                            <td>{{ $totalUnits }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
@endforeach




<div class="modal fade" id="assign" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign Subject</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('assign.subject') }}" method="POST" id="addForm">
                @csrf
                <input type="hidden" name="curriculum_id" value="{{ $curriculumId }}">
                <div class="mb-3">
                    <label for="semester" class="col-form-label">Semester:</label>
                    <select class="form-control" id="semester" name="semester" required>
                        <option value="" disabled selected>Select Semester</option>
                        <option value="First">First Semester</option>
                        <option value="Second">Second Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="yearlevel" class="col-form-label">Year Level:</label>
                    <select class="form-control" id="yearlevel" name="yearlevel" required>
                        <option value="" disabled selected>Select Year Level</option>
                        <option value="First">First Year</option>
                        <option value="Second">Second Year</option>
                        <option value="Third">Third Year</option>
                        <option value="Fourth">Fourth Year</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="subject" class="col-form-label">Subjects:</label>
                    @foreach($subjects as $sub)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="{{ $sub->requisite_id }}" name="subjects[]" value="{{ $sub->requisite_id }}">
                            <label class="form-check-label" for="{{ $sub->requisite_id }}">
                                {{ $sub->subject_code }} - {{ $sub->subject }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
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
    //SUCCESS & ERROR ALERT TO FADEOUT
    setTimeout(function () {
        $("#success-alert").fadeOut("slow");
    }, 3000);

    setTimeout(function () {
        $("#error-alert").fadeOut("slow");
    }, 5000);

    $(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});
</script>

@endsection
