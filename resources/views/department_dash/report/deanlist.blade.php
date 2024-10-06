@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">
    @if($user->pass_stats === 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var myModal = new bootstrap.Modal(document.getElementById('form'), {
            backdrop: 'static',
            keyboard: false
        });

        myModal.show();
    });
</script>
@endif
<div class="modal fade" id="form" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="icon-box">
                    <i class="fas fa-lock"></i>
                </div>
                <h4 class="modal-title w-100">Security Purposes</h4>
            </div>
            <div class="modal-body">
                <p>You are required to change your temporary password to secure your account and set your information.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.department') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
    <div class="row">
        <div class="col-4" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <form action="{{ route('deanlist') }}" method="GET">
                    @csrf
                    <div class="form-column">
                        <div class="form-group col-md-12">
                            <label for="schoolYear">School Year</label>
                            <select class="form-control" id="schoolYear" name="schoolYear" required>
                                @php
                                    $uniqueYears = $evaluation->unique('school_year');
                                @endphp
                                @foreach($uniqueYears as $eval)
                                    <option value="{{ $eval->school_year }}">{{ $eval->school_year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="semester">Semester</label>
                            <select class="form-control" id="semester" name="semester" required>
                                @php
                                    $uniqueSem = $evaluation->unique('semester');
                                @endphp
                                @foreach($uniqueSem as $eval)
                                    <option value="{{ $eval->semester }}">{{ $eval->semester }} Semester</option>
                                @endforeach
                            </select>
                        </div>
                        <h6>School Year: {{ session('selected_school_year') }}</h6>
                        <h6>Semester: {{ session('selected_semester') }}</h6>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4 ml-auto" style="margin-top: 10px;">
        <div class="search-bar">
            <input type="search" class="form-control" placeholder="Find student here" name="search" style="width: 100%; border-radius: 20px;">
        </div>
    </div>
    <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px;">
                <h6>Dean List</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID No.</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Average</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class='text-secondary text-s font-weight-bold'>
                            @foreach($dean as $student)
                                @if($student->average_finalGrade < 1.7)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $student->id_no }}</td>
                                    <td>{{ $student->stud_lastname }} {{ $student->stud_firstname }} {{ $student->stud_middlename }}</td>
                                    <td class="text-center">@if($student->final !== null) {{ number_format($student->average_finalGrade, 1) }} @else - @endif</td>
                                    <td class="text-center">
                                        <a href="{{ route('deanDetails', ['stud_id' => $student->id_no]) }}" class="btn btn-sm btn-rounded btn-outline-primary" title="Dean Lister Details">
                                            <span class="btn-icon-center text-primary">
                                                <i class="fa fa-eye color-primary"></i>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                                @else

                                @endif
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total Students:</th>
                                <th class="text-center">{{ count($dean) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="//cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    // Handle the keyup event on the search input
    $('input[name="search"]').keyup(function () {
        var searchText = $(this).val().toLowerCase();

        // Loop through each table and filter rows
        $('.table').each(function () {
            var table = $(this);

            table.find('tbody tr').each(function () {
                var row = $(this);

                // Check if the row contains the search text
                var containsSearchText = row.text().toLowerCase().includes(searchText);

                // Show/hide the row based on the search result
                row.toggle(containsSearchText);
            });
        });
    });
});
</script>


@endsection
