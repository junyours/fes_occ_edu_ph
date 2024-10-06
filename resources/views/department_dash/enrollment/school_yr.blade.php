@extends('department_dash.dep_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">
<div class="container-fluid py-4">
<div class="d-flex justify-content-end">
    <button class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#student">
    <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span> 
        Add School Year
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
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>School Year Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-hover" id="table" style="width: 100%">
            <thead>
                <tr>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">School Year</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Semester</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                </tr>
            </thead>
            <tbody class='text-center text-secondary text-s font-weight-bold'>
                 @foreach($schoolyr as $schoolyear)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $schoolyear->school_year }}</td>
                    <td>{{ $schoolyear->semester }}</td>
                    <td>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-info assign-evaluation" data-toggle="modal" data-target="#assign" data-eval-id="{{ $schoolyear->ph_evalid }}" title="Upload Class List">
                        <span class="btn-icon-center text-info"></span>
                        <i class="fa fa-plus color-info"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-evaluation" data-toggle="modal" data-target="#editModal" data-eval-id="{{ $schoolyear->ph_evalid }}" data-school-year="{{ $schoolyear->school_year }}" data-semester="{{ $schoolyear->semester }}" title="Edit">
                        <span class="btn-icon-center text-warning"></span>
                        <i class="fa fa-pen color-danger"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-evaluation" data-toggle="modal" data-target="#archiveModal" data-eval-id="{{ $schoolyear->ph_evalid }}" title="Archive">
                        <span class="btn-icon-center text-danger"></span>
                        <i class="fa fa-archive color-danger"></i>
                    </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
</div>

<!-- ADD SCHOOL YEAR MODAL -->
<div class="modal fade" id="student" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add School Year</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('sy_post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="school_year">School Year</label>
                        <input type="text" id="school_year" name="school_year" class="form-control" placeholder="Input School Year here..." required/>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="semester">Semester</label>
                        <select class="form-control" name="semester" id="semester" required>
                            <option value="" disabled selected>Select Semester</option>
                            <option value="First">First Semester</option>
                            <option value="Second">Second Semester</option>
                            <option value="Summer">Summer</option>
                        </select>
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


<div class="modal fade" id="assign" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign Evaluation</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('ph_classlist') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="ph_evalid" name="ph_evalid" />
                    <div class="mb-3">
                        <label class="form-label" for="class_list">Upload Class List</label>
                        <input type="file" name="file" class="form-control" required accept=".xlsx, .xls">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit-button">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span> 
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- EDIT SCHHOL YEAR MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit School Year</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none;">
                <!-- Success message will be displayed here -->
            </div>

            <div class="alert alert-danger" style="display: none;">
                <!-- Error message will be displayed here -->
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="ph_evalid" id="edit-eval-id">
                    <div class="mb-3">
                        <label for="edit-school-year" class="col-form-label">School Year:</label>
                        <input type="text" class="form-control" id="edit-school-year" name="school_year" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-semester" class="col-form-label">Semester:</label>
                        <select class="form-control" id="edit-semester" name="semester" required>
                            <option value="" disabled selected>Select Semester</option>
                            <option value="First">First Semester</option>
                            <option value="Second">Second Semester</option>
                            <option value="Summer">Summer</option>
                        </select>
                    </div>
                    <!-- <div class="mb-3">
                        <label for="edit-status">Default:</label>
                        <select class="form-control" name="status" id="edit-status">
                            <option value="" disabled selected>Select Default</option>
                            <option value="0">Inactive</option>
                            <option value="1">Active</option>
                        </select>
                    </div> -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="editBtn">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span> 
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Archive Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
            <div class="alert alert-success" style="display: none;">
                <!-- Success message will be displayed here -->
            </div>

            <div class="alert alert-danger" style="display: none;">
                <!-- Error message will be displayed here -->
            </div>
                <div class="icon-box">
                    <i class="material-icon">!</i>
                </div>						
                    <h4 class="modal-title w-100">Archiving School Year?</h4>	
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                    <div class="modal-body">
                        <p>Are you sure you want to archive this school year?</p>
                </div>
                    <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="archiveForm" method="POST">
                        @csrf
                        @method('GET')
                        <input type="hidden" name="ph_evalid" id="archive-eval-id">
                        <button type="submit" class="btn btn-danger" id="archiveBtn">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span> 
                            Archive
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('scripts')
<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>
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

setTimeout(function() {
    $("#success-alert").fadeOut("slow");
}, 1000);

// Set a timeout to hide the error message after 1 second (1000 milliseconds)
setTimeout(function() {
    $("#error-alert").fadeOut("slow");
}, 1000);


 // Handle Edit Evaluation Modal
$(document).on('click', '.edit-evaluation', function () {
    const evalId = $(this).data('eval-id');
    const schoolyear = $(this).data('school-year');
    const semester = $(this).data('semester');
    
    // Set values in the edit modal
    $('#edit-eval-id').val(evalId);
    $('#edit-school-year').val(schoolyear);
    $('#edit-semester').val(semester);

    // Show the edit modal
    $('#editModal').modal('show');
});

// Handle form submission for updating the evaluation
$('#editForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evalId = $('#edit-eval-id').val();
    const schoolYear = $('#edit-school-year').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/school_year/${evalId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const schoolyear = $('#edit-school-year').val();
            const semester = $('#edit-semester').val();

            $(`tr[data-eval-id="${evalId}"] td:nth-child(2)`).text(schoolyear);
            $(`tr[data-eval-id="${evalId}"] td:nth-child(3)`).text(semester);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("School Year updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/school_year';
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

// Handle Archive Evaluation Modal
$(document).on('click', '.archive-evaluation', function () {
    const evalId = $(this).data('eval-id');
    $('#archive-eval-id').val(evalId);
    $('#archiveModal').modal('show');
});

// Handle form submission for archiving the department
$('#archiveForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evalId = $('#archive-eval-id').val();

    // Show the loading spinner
    $('#archiveBtn .spinner-border').show();

    $.ajax({
        url: `/school_year/${evalId}/archive`,
        method: 'GET',
        data: formData,
        success: function (response) {
            //console.log(response);
            $('#archiveBtn .spinner-border').hide();
            $(".alert-success").show().html("School Year archived successfully!");
            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/school_year';
            }, 1000);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            // Handle error
            console.error('AJAX error:', textStatus, errorThrown);
            $('#archiveBtn .spinner-border').hide();
            $(".alert-danger").show().html("An error occurred!");
        }
    });
});


//FOR ASSIGNIN EVALUATION (UPLOAD)
$(document).ready(function () {
    $('.assign-evaluation').click(function () {
        var evalId = $(this).data('eval-id');
        $('#ph_evalid').val(evalId);
    });

    $('#submit-button').click(function () {
        // Show the loading spinner
        $('#submit-button .spinner-border').show();
    });
});
</script>

@endsection
