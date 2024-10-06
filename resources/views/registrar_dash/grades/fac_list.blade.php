@extends('registrar_dash.reg_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">

<div class="container-fluid py-4">
<div class="d-flex justify-content-end">
    <button type="button" class="btn btn-rounded btn-primary set-date" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#date" data-evaluation-id="{{ $evaluation->first()->evaluation_id }}">
        <span class="btn-icon-left text-info"><i class="fa fa-calendar color-info"></i></span>
       Set Date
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

    <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Faculty List</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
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
                                    <a type="button" class="btn btn-sm btn-rounded btn-outline-info"
                                        href="{{ route('fac_list_sub', ['faculty' => $fac->faculty, 'program' => $fac->program, 'schoolYr' => $schoolYr, 'sems' => $sems]) }}">
                                        <span class="btn-icon-center text-info"></span>
                                        Subjects
                                    </a>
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

    //SUCCESS & ERROR ALERT TO FADEOUT
    setTimeout(function () {
        $("#success-alert").fadeOut("slow");
    }, 3000);

    setTimeout(function () {
        $("#error-alert").fadeOut("slow");
    }, 5000);


    $(document).on('click', '.set-date', function () {
    const evaluationId = $(this).data('evaluation-id');
    const grade_sdate = $(this).data('grade_sdate');
    const grade_edate = $(this).data('grade_edate');

    // Set values in the edit modal
    $('#edit-evaluation-id').val(evaluationId);
    $('#edit-grade_sdate').val(grade_sdate);
    $('#edit-grade_edate').val(grade_edate);

    // Show the edit modal
    $('#date').modal('show');
});

// Handle form submission for updating the evaluation
$('#dateForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evaluationId = $('#edit-evaluation-id').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/grade-date/${evaluationId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const grade_sdate = $('#edit-grade_sdate').val();
            const grade_edate = $('#edit-grade_edate').val();

            $(`tr[data-evaluation-id="${evaluationId}"] td:nth-child(2)`).text(grade_sdate);
            $(`tr[data-evaluation-id="${evaluationId}"] td:nth-child(3)`).text(grade_edate);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Setting a date for opening and closing for uploading of grades is successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#dateForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/grade-index';
            }, 1000);
        },
        error: function (error) {
            $('#editBtn .spinner-border').hide();
            if (error.responseJSON && error.responseJSON.error) {
                $(".alert-danger").show().html(error.responseJSON.error);
            } else {
                $(".alert-danger").show().html("An error occurred!");
            }
        }
    });
});
</script>
@endsection