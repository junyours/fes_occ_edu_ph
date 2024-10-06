@extends('components.layout.home')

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
                <a href="{{ route('profile.guidance') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
    <!-- <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#eval">
            <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
            Add Evaluation
        </button>
    </div> -->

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
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Default</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach($evaluations as $evaluation)
                            <tr data-evaluation-id="{{ $evaluation->evaluation_id }}">
                                <td scope="row" class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->school_year }}</td>
                                <td class='text-center text-secondary text-s font-weight-bold'>{{ $evaluation->semester }}</td>
                                <td class="text-center text-s font-weight-bold default-badge {{ $evaluation->statuspub == 0 ? 'badge-inactive' : 'badge-active' }}" title="Status">
                                    {{ $evaluation->statuspub == 0 ? 'Need to deploy' : 'Deployed' }}
                                </td>
                                <td class="text-center text-s font-weight-bold default-badge {{ $evaluation->status == 0 ? 'badge-inactive' : 'badge-active' }}" title="Default">
                                    {{ $evaluation->status == 0 ? 'Inactive' : 'Active' }}
                                </td>
                                <td class='text-center text-secondary text-s font-weight-bold'>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-primary set-date" data-toggle="modal" data-target="#date" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Set a Date">
                                        <span class="btn-icon-center text-primary"></span>
                                        <i class="fa fa-calendar color-primary"></i>
                                    </button>
                                    @if(!empty($evaluation->filename))
                                        @php
                                        $publish = $evaluation->question->where('status', 1)->isNotEmpty();
                                        @endphp
                                        @if($publish)
                                            <!--None-->
                                        @else
                                            <button type="button" class="btn btn-sm btn-rounded btn-outline-primary view-evaluation" data-toggle="modal" data-target="#view" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Need to Publish">
                                                <span class="btn-icon-center text-primary"></span>
                                                <i class="fa fa-eye color-primary"></i>
                                            </button>
                                        @endif
                                    @endif
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-evaluation" data-toggle="modal" data-target="#editModal" data-evaluation-id="{{ $evaluation->evaluation_id }}" title="Edit">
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

<div class="modal fade" id="date" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Set Date for Evaluation</h5>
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
                    <label for="edit-eval_edate" class="col-form-label">End Date:</label>
                    <input type="date" class="form-control" id="edit-eval_edate" name="eval_edate" required>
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
                <label name="question" class="col-form-label">Evaluation Questionnaire:</label>
                <ul id="questions-list">
                    <!-- Questions will be displayed here -->
                </ul>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="deployBtn">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Deploy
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
                        <label for="edit-status">Default:</label>
                        <select class="form-control" name="status" id="edit-status">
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
        url: '/getFilename/' + evaluationId,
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

    // Fetch the questions and criteria associated with the evaluation
    $.ajax({
        url: '/getQuestions/' + evaluationId,
        method: 'GET',
        success: function (data) {
            var questionsList = modal.find('#questions-list');
            questionsList.empty();

            var criterias = {}; // Group criteria

            data.forEach(function (item) {
                var question = item.question;
                var criteria = item.criteria;

                if (!criterias[criteria]) {
                    criterias[criteria] = [];
                }

                criterias[criteria].push(question);
            });

            // Display criteria and questions
            for (var criteria in criterias) {
                var criteriaListItem = $('<li style="font-weight: bold;">').text(criteria);
                var questionList = $('<ul>');

                criterias[criteria].forEach(function (question) {
                    var questionListItem = $('<li style="font-style: Italic;">').text('- ' + question);
                    questionList.append(questionListItem);
                });

                questionsList.append(criteriaListItem);
                questionsList.append(questionList);
            }
        },
        error: function () {
            console.error('Error fetching questions.');
        }
    });


// Handle form submission for publish (status)
modal.find('#publish').submit(function (e) {
    e.preventDefault();

    // Show the loading spinner
    $('#deployBtn .spinner-border').show();

    $.ajax({
        url: '/updateStatus/' + evaluationId,
        method: 'PUT',
        data: {
            _token: '{{ csrf_token() }}',
            _method: 'PUT',
            status: 1,
        },
        success: function (response) {
            $('#deployBtn .spinner-border').hide();
            if (response.message) {
                $(".alert-success").show().html(response.message);

                setTimeout(function () {
                    window.location.href = '/evaluation';
                }, 1000);
            } else {
                $(".alert-danger").show().html(response.error);
            }
        },
        error: function () {
            $('#deployBtn .spinner-border').hide();
            $(".alert-danger").show().html("An error occurred");
        }
    });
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


//For preview
$(document).on('click', '.view-evaluation', function () {
    const id = $(this).data('evaluation-id');
    const filename = $(this).data('filename');

    $('#prev-evaluation-id').val(id);
    $('#prev-filename').val(filename);

    $('#view').modal('show');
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
    const evaluationId = $(this).data('evaluation-id');
    const status = $(this).data('status');

    // Set values in the edit modal
    $('#edit-evaluation-id').val(evaluationId);
    $('#edit-status').val(status);

    // Show the edit modal
    $('#editModal').modal('show');
});

// Handle form submission for updating the evaluation
$('#editForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const evaluationId = $('#edit-evaluation-id').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/evaluation/${evaluationId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const status = $('#edit-status').val();

            $(`tr[data-evaluation-id="${evaluationId}"] td:nth-child(2)`).text(status);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Evaluation updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/evaluation';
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


$(document).on('click', '.set-date', function () {
    const evaluationId = $(this).data('evaluation-id');
    const eval_edate = $(this).data('eval_edate');

    // Set values in the edit modal
    $('#edit-evaluation-id').val(evaluationId);
    $('#edit-eval_edate').val(eval_edate);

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
        url: `/update-date/${evaluationId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const eval_edate = $('#edit-eval_edate').val();

            $(`tr[data-evaluation-id="${evaluationId}"] td:nth-child(2)`).text(eval_edate);

            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Evaluation updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/evaluation';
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
