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
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#eval">
            <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
            Add School Year
        </button>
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

    <div class="col-12" style="margin-top: 30px;">
        <div class="card mb-4" style="padding: 15px;">
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                <h6>Evaluation Details</h6>
                <p style="font-size: 13px;">(Note: The EYE icon indicates that it need to be deploy.)</p>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">School Year</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Semester</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Default</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($sy as $evaluation)
                            <tr data-evaluation-id="{{ $evaluation->evaluation_id }}">
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->school_year }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->semester }}</td>
                                <td class="text-center text-s font-weight-bold default-badge {{ $evaluation->r_status == 0 ? 'badge-inactive' : 'badge-active' }}" title="Default">
                                    {{ $evaluation->r_status == 0 ? 'Inactive' : 'Active' }}
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-info assign-evaluation" data-toggle="modal" data-target="#assign" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Upload Class List">
                                        <span class="btn-icon-center text-info"></span>
                                        <i class="fa fa-plus color-info"></i>
                                    </button>
                                    @if($evaluation->r_pub == 0)
                                        <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-evaluation" data-toggle="modal" data-target="#view" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Need to Publish">
                                            <span class="btn-icon-center text-primary"></span>
                                            <i class="fa fa-eye color-primary"></i>
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-primary set-date" data-toggle="modal" data-target="#date" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Set a Date for opening and closing uploading of grades">
                                        <span class="btn-icon-center text-primary"></span>
                                        <i class="fa fa-calendar color-primary"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-primary set-date-reopen" data-toggle="modal" data-target="#reopen" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Set a Date for reopening uploading of grades">
                                        <span class="btn-icon-center text-primary"></span>
                                        <i class="fa fa-lock-open color-primary"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-evaluation" data-toggle="modal" data-target="#editModal" data-evaluation-id="{{ $evaluation->evaluation_id }}" data-school-year="{{ $evaluation->school_year }}" data-semester="{{ $evaluation->semester }}" title="Edit">
                                        <span class="btn-icon-center text-warning"></span>
                                        <i class="fa fa-pen color-danger"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-evaluation" data-toggle="modal" data-target="#archiveModal" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Archive">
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
</div>
</div>
</div>


<!-- ADD EVALUATION -->
<div class="modal fade" id="eval" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Evaluation</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('reg.store') }}" method="POST">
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

<!-- ASSIGN EVALUATION -->
<div class="modal fade" id="assign" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign Evaluation</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('reg.classList') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="evaluation_id" name="evaluation_id" />
                    <div class="mb-3">
                        <label class="form-label" for="class_list">Upload Class List</label>
                        <input type="file" name="files[]" class="form-control" required accept=".xlsx, .xls" multiple>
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


<!-- EDIT EVALUATION MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Evaluation</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message-->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message-->
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="evaluation_id" id="edit-evaluation-id">
                    <div class="mb-3">
                        <label for="edit-school-year" class="col-form-label">School Year:</label>
                        <input type="text" class="form-control" id="edit-school-year" name="school_year" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-semester" class="col-form-label">Semester:</label>
                        <select class="form-control" id="edit-semester" name="semester" required>
                            <option value="" disabled selected>Select Semester</option>
                            <option value="First">First</option>
                            <option value="Second">Second</option>
                            <option value="Summer">Summer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-r_status">Default:</label>
                        <select class="form-control" name="r_status" id="edit-r_status">
                            <option value="" disabled selected>Select Default</option>
                            <option value="0">Inactive</option>
                            <option value="1">Active</option>
                        </select>
                    </div>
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
                <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message -->
                </div>
                <div class="icon-box">
                    <i class="material-icon">!</i>
                </div>
                <h4 class="modal-title w-100">Archiving Evaluation?</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to archive this evaluation?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form id="archiveForm" method="POST">
                    @csrf
                    @method('GET')
                    <input type="hidden" name="evaluation_id" id="archive-evaluation-id">
                    <button type="submit" class="btn btn-danger" id="archiveBtn">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Archive
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- PREVIEW -->
<div class="modal fade" id="view" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Preview</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
            <form id="publish" method="POST">
                <input type="hidden" name="evaluation_id" id="prev-evaluation-id">
                <label name="filename" class="col-form-label">Filename of Upload Class List:</label>
                <ul id="filename-list">
                    <!-- Filenames will be displayed here -->
                </ul>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="deployBtn">
                        <span class="spinner-border spinner-border-sm" role="r_status" aria-hidden="true" style="display: none;"></span>
                        Deploy
                    </button>
                </div>
            </form>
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

<div class="modal fade" id="reopen" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Set Date for Reopening of Uploading Grades</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
            <form id="reopendateForm" method="POST">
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


$('#view').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var evaluationId = button.data('evaluation-id');

    var modal = $(this);
    modal.find('#prev-evaluation-id').val(evaluationId);

    // Fetch the filename associated with the evaluation
    $.ajax({
        url: '/registrar-getFilename/' + evaluationId,
        method: 'GET',
        success: function (filenameData) {
            var filenameList = modal.find('#filename-list');
            filenameList.empty();

            if (filenameData.filenames.length > 0) {
                filenameData.filenames.forEach(function (filename) {
                    var filenameListItem = $('<li>').text('- ' + filename);
                    filenameList.append(filenameListItem);
                });
            } else {
                console.error('Filenames not found.');
            }
        },
        error: function () {
            console.error('Error fetching filenames.');
        }
    });
});

//FOR ASSIGNIN EVALUATION (UPLOAD)
$(document).ready(function () {
    $('.assign-evaluation').click(function () {
        var evaluationId = $(this).data('evaluation-id');
        $('#evaluation_id').val(evaluationId);
    });

    $('#submit-button').click(function () {
        // Show the loading spinner
        $('#submit-button .spinner-border').show();
    });
});

//DATA TABLE
$(document).ready(function () {
    $('#table').DataTable({
        "language": {
            "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
        }
    });
});

// Handle Edit Evaluation Modal
$(document).on('click', '.edit-evaluation', function () {
    const schoolyearId = $(this).data('evaluation-id');
    const schoolyear = $(this).data('school-year');
    const semester = $(this).data('semester');
    const status = $(this).data('r_status');

    // Set values in the edit modal
    $('#edit-evaluation-id').val(schoolyearId);
    $('#edit-school-year').val(schoolyear);
    $('#edit-semester').val(semester);
    $('#edit-r_status').val(status);

    // Show the edit modal
    $('#editModal').modal('show');
});

// Handle form submission for updating the evaluation
$('#editForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const schoolyearId = $('#edit-evaluation-id').val();
    const schoolYear = $('#edit-school-year').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/registrar/${schoolyearId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const schoolyear = $('#edit-school-year').val();
            const semester = $('#edit-semester').val();
            const status = $('#edit-r_status').val();

            $(`tr[data-evaluation-id="${schoolyearId}"] td:nth-child(2)`).text(schoolyear);
            $(`tr[data-evaluation-id="${schoolyearId}"] td:nth-child(3)`).text(semester);
            $(`tr[data-evaluation-id="${schoolyearId}"] td:nth-child(4)`).text(status);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Evaluation updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/registrar-sy';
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
    const evaluationId = $(this).data('evaluation-id');
    $('#archive-evaluation-id').val(evaluationId);
    $('#archiveModal').modal('show');
});

// Handle form submission for archiving the department
$('#archiveForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evaluationId = $('#archive-evaluation-id').val();

    // Show the loading spinner
    $('#archiveBtn .spinner-border').show();

    $.ajax({
        url: `/registrar/${evaluationId}/archive`,
        method: 'GET',
        data: formData,
        success: function (response) {
            //console.log(response);
            $('#archiveBtn .spinner-border').hide();
            $(".alert-success").show().html("Evaluation archived successfully!");
            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/registrar-sy';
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


// Trigger the modal and define the 'modal' variable
$('#view').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var evaluationId = button.data('evaluation-id');
    var modal = $(this);

    // Set the evaluation ID in the hidden input field
    modal.find('#prev-evaluation-id').val(evaluationId);

    // Handle form submission for publish (status)
    modal.find('#publish').submit(function (e) {
        e.preventDefault();

        // Show the loading spinner
        modal.find('#deployBtn .spinner-border').show();

        $.ajax({
            url: `/registrar-updateStatus/` + evaluationId,
            method: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'PUT',
                r_status: 1,
            },
            success: function (response) {
                modal.find('#deployBtn .spinner-border').hide();
                if (response.message) {
                    modal.find(".alert-success").show().html(response.message);

                    setTimeout(function () {
                        window.location.href = '/registrar-sy';
                    }, 1000);
                } else {
                    modal.find(".alert-danger").show().html(response.error);
                }
            },
            error: function () {
                modal.find('#deployBtn .spinner-border').hide();
                modal.find(".alert-danger").show().html("An error occurred");
            }
        });
    });
});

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
                window.location.href = '/registrar-sy';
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



$(document).on('click', '.set-date-reopen', function () {
    const evalId = $(this).data('evaluation-id');
    const grade_sdate = $(this).data('grade_sdate');
    const grade_edate = $(this).data('grade_edate');

    // Set values in the edit modal
    $('#edit-evaluation-id').val(evalId);
    $('#edit-grade_sdate').val(grade_sdate);
    $('#edit-grade_edate').val(grade_edate);

    // Show the edit modal
    $('#reopen').modal('show');
});

// Handle form submission for updating the evaluation
$('#reopendateForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evalId = $('#edit-evaluation-id').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/grade-reopen/${evalId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const grade_sdate = $('#edit-grade_sdate').val();
            const grade_edate = $('#edit-grade_edate').val();

            $(`tr[data-evaluation-id="${evalId}"] td:nth-child(2)`).text(grade_sdate);
            $(`tr[data-evaluation-id="${evalId}"] td:nth-child(3)`).text(grade_edate);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Setting a date for reopening for uploading of grades is successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#dateForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/registrar-sy';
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
