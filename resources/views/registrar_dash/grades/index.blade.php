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
    <div class="col-4" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>School Year and Semester</h6>
            </div>
            <form action="{{ route('reg.facultyList') }}" method="POST">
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
    <div class="col-8" style="margin-top: 10px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Faculty List</h6>
                <p style="font-size: 13px; margin-left: 20px;">(Note: The RED badge indicates that you need to deploy the verified subject grade.)</p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div style="display: flex; justify-content: flex-end">
                    <div class="col-md-4" style="margin-bottom: 20px;">
                        <div class="search-bar" style="margin-left: auto;">
                            <input type="search" class="form-control" placeholder="Find faculty here" name="search" style="width: 100%; border-radius: 20px;">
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
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty ID</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Faculty Name</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($list as $fac)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $fac->faculty_id }}</td>
                                <td>{{ $fac->faculty }}</td>
                                <td>
                                    <div style="position: relative; display: inline-block;">
                                        <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                                            href="{{ route('fac_list_sub', ['faculty' => $fac->faculty, 'schoolYr' => $schoolYear, 'sems' => $semester]) }}">
                                            <span class="btn-icon-center text-info"></span>
                                            Subjects
                                        </a>
                                        @if($fac->status_count > 0)
                                        <span class="badge bg-danger" style="position: absolute; top: -5px; right: -5px; color: white;">{{$fac->status_count}}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="date" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Set Date for Uploading Grades</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
            <form id="dateForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="evaluation_id" id="edit-evaluation-id">
                <div class="mb-3">
                    <label for="edit-grade_sdate" class="col-form-label">Start Date:</label>
                    <input type="date" class="form-control" id="edit-grade_sdate" name="grade_sdate" required>
                </div>
                <div class="mb-3">
                    <label for="edit-grade_edate" class="col-form-label">End Date:</label>
                    <input type="date" class="form-control" id="edit-grade_edate" name="grade_edate" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="deployBtn">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Set
                    </button>
                </div>
            </form>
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
//DATA TABLE
// $(document).ready(function () {
//     $('#table').DataTable({
//         "language": {
//             "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
//         }
//     });
// });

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

  //SUCCESS & ERROR ALERT TO FADEOUT
  setTimeout(function () {
        $("#success-alert").fadeOut("slow");
    }, 3000);

    setTimeout(function () {
        $("#error-alert").fadeOut("slow");
    }, 5000);

</script>
@endsection
