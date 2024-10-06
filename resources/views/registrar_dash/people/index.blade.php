@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">

<div class="container-fluid py-4">
    @if ($user->pass_stats === 0)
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
                <p>You are required to change your temporary password to secure your account.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="{{ route('profile.registrar') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
    <div id="loading" style="display: none;">
        <div class="text-center">
            <p>Loading...</p>
            <div class="spinner-border" role="status">
                <span class="visually-hidden"></span>
            </div>
        </div>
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
<div class="row">
    <div class="col-3" style="margin-top: 10px;">
        <div class="card mb-3" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>School Year and Semester</h6>
            </div>
            <form action="{{ route('enroll_student') }}" method="POST">
                @csrf
                <div class="form-column">
                    <div class="form-group col-md-12">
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
                    <div class="form-group col-md-12">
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
                    <h6>School Year: {{ session('selected_school_year') }}</h6>
                    <h6>Semester: {{ session('selected_semester') }}</h6>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
    <div class="col-9" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>List of Student Enrolled</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div style="display: flex; justify-content: flex-end">
                    <div class="col-md-4" style="margin-bottom: 20px;">
                        <div class="search-bar" style="margin-right: -100px;">
                            <input type="search" class="form-control" placeholder="Find student here" name="search" style="width: 70%; border-radius: 20px;">
                        </div>
                    </div>
                </div>
                <div class="table-responsive p-0">
                @if(empty($list))
                    <div class="text-center">
                        <img src="{{ asset('assets/images/select.png') }}" alt="No Data Image" style="width: 50%; height: 50%"/>
                    </div>
                @else
                    <table class="table table-bordered" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student ID</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Student Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Course</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Major</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($list as $stud)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $stud->id_no }}</td>
                                <td>{{ $stud->stud_lastname }} {{ $stud->stud_firstname }} {{ $stud->stud_middlename }}</td>
                                <td>{{ $stud->program }}</td>
                                <td>{{ $stud->major }}</td>
                                <td>
                                    <a href="{{route('getSubject', ['studentId' => $stud->id_no])}}" class="btn btn-sm btn-rounded btn-outline-primary" title="Subjects">
                                        <span class="btn-icon-center text-primary">
                                            <i class="fa fa-eye color-primary"></i>
                                        </span>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">Total Students:</th>
                                <th class="text-center">{{ count($list) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    @endif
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
