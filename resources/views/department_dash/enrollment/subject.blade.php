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

<div class="d-flex justify-content-end">
    <!-- <button class="btn btn-rounded btn-success" style="margin-bottom: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#save">
        Save
    </button> -->
    <button class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" type="button" data-toggle="modal" data-target="#subject">
    <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span> 
        Add Subject
    </button>
</div>


@if(session('success'))
    <div class="alert alert-success" id="success-alert">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" id="error-alert">
        {{ session('error') }}
    </div>
@endif


<div class="col-12" style="margin-top: 30px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Subject Details</h6> 
</div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">

    <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject Code</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Subject</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Pre-requisite</th>
                    <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Units</th>
                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                </tr>
            </thead>
            <tbody class='text-secondary text-s font-weight-bold'>
            @foreach($sub as $subject)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->subject }}</td>
                    <td>{{ $subject->pre_requisite }}</td>
                    <td>{{ $subject->units }}</td>
                    <td class="text-center">
                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-subjects"
                            data-toggle="modal"
                            data-target="#editModal"
                            data-subject-id="{{ $subject->requisite_id }}"
                            data-subject-code="{{ $subject->subject_code }}"
                            data-subject="{{ $subject->subject }}"
                            data-units="{{ $subject->units }}"
                            data-pre_requisite="{{ $subject->pre_requisite }}">
                        <span class="btn-icon-center text-warning"></span>
                        <i class="fa fa-pen color-danger"></i>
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

<!-- ADD SUBJECT MODAL -->
<div class="modal fade" id="subject" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Subject</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="{{ route('storePreRequisite') }}" method="POST" id="addForm">
            @csrf
            <div class="mb-3">
                <label for="subject_code" class="col-form-label">Subject Code:</label>
                <input type="text" class="form-control" id="subject_code" name="subject_code" required>
            </div>
            <div class="mb-3">
                <label for="subject" class="col-form-label">Subject:</label>
                <input type="text" class="form-control" id="subject" name="subject" required>
            </div>
            <div class="mb-3">
                <label for="units" class="col-form-label">Units:</label>
                <input type="text" class="form-control" id="units" name="units">
            </div>
            <div class="mb-3">
                <label for="pre_requisite_add" class="col-form-label">Pre-requisite:</label>
                <select class="form-control" name="pre_requisite" id="pre_requisite_add">
                    <option value="" disabled selected>Select Pre-requisite</option>
                    <option value="None">None</option>
                    @foreach($sub as $subject)
                        <option value="{{ $subject->subject_code }} - {{ $subject->subject }}">{{ $subject->subject_code }} - {{ $subject->subject }}</option>
                    @endforeach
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

<!-- EDIT SUBJECT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Subject</h5>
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
                    <input type="hidden" name="requisite_id" id="edit-subject-id">
                    <div class="mb-3">
                        <label for="edit-subject-code" class="col-form-label">Subject Code:</label>
                        <input type="text" class="form-control" id="edit-subject-code" name="subject_code" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit-subject" class="col-form-label">Subject:</label>
                        <input type="text" class="form-control" id="edit-subject" name="subject" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit-units" class="col-form-label">Units:</label>
                        <input type="text" class="form-control" id="edit-units" name="units" required>
                    </div>
                    <div class="mb-3">
                        <label for="pre_requisite_edit" class="col-form-label">Pre-requisite:</label>
                        <select class="form-control" name="pre_requisite" id="pre_requisite_edit" required>
                            <option value="" disabled selected>Select Pre-requisite</option>
                            <option value="None">None</option> <!-- Add this line for the "None" option -->
                            @foreach($sub as $subject)
                                <option value="{{ $subject->subject_code }} - {{ $subject->subject }}">{{ $subject->subject_code }} - {{ $subject->subject }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Subject</button>
</form>
                    </div>
                </form>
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

    //SUCCESS & ERROR ALERT TO FADEOUT
    setTimeout(function () {
        $("#success-alert").fadeOut("slow");
    }, 3000);

    setTimeout(function () {
        $("#error-alert").fadeOut("slow");
    }, 5000);

    $(document).on('click', '.edit-subjects', function () {
    const subjectId = $(this).data('subject-id');
    const subject_code = $(this).data('subject-code');
    const subject = $(this).data('subject');
    const units = $(this).data('units');
    const pre_requisite = $(this).data('pre_requisite');

    // Set values in the edit modal
    $('#edit-subject-id').val(subjectId);
    $('#edit-subject-code').val(subject_code);
    $('#edit-subject').val(subject);
    $('#edit-units').val(units);
    $('#pre_requisite_edit').val(pre_requisite);

    // Show the edit modal
    $('#editModal').modal('show');
});

// Handle form submission for updating the evaluation
$('#editForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const subjectId = $('#edit-subject-id').val();
    const subject_code = $('#edit-subject-code').val();
    const subject = $('#edit-subject').val();
    const units = $('#edit-units').val();
    const pre_requisite = $('#pre_requisite_edit').val();
    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: '/update-subject/' + subjectId,
        method: 'PUT',
        data: formData,
        success: function (response) {
            // Update the table row with the updated data
            const subject_code = $('#edit-subject-code').val();
            const subject = $('#edit-subject').val();
            const units = $('#edit-units').val();
            const pre_requisite = $('#pre_requisite_edit').val();

            $(`tr[data-subject-id="${subjectId}"] td:nth-child(2)`).text(subject_code);
            $(`tr[data-subject-id="${subjectId}"] td:nth-child(3)`).text(subject);
            $(`tr[data-subject-id="${subjectId}"] td:nth-child(4)`).text(pre_requisite);
            $(`tr[data-subject-id="${subjectId}"] td:nth-child(5)`).text(units);


            $('#editBtn .spinner-border').hide();

            $(".alert-success").show().html("Subject updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/subject';
            }, 1000);
        },
        error: function (error) {
            $(".alert-success").show().html("Subject updated successfully!");

            // Clear the form inputs after a successful update (optional)
            $('#editForm')[0].reset();

            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/subject';
            }, 1000);
        }
    });
});

</script>

    
@endsection