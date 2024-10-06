@extends('mis-dash.mis_home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{asset('assets/css/department.css')}}">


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
                <a href="{{ route('profile.mis') }}"><button type="submit" class="btn btn-danger">Change</button></a>
            </div>
        </div>
    </div>
</div>
<div class="col-4" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
            <h6>School Year and Semester</h6>
        </div>
        <form action="{{ route('studListpost') }}" method="POST">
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

<div class="col-md-4" style="margin-left: 200px;">
    <div class="search-bar">
        <input type="search" class="form-control" placeholder="Find student here" name="search" style="width: 100%; border-radius: 20px;">
    </div>
</div>


<div class="col-12" style="margin-top: 10px;">
    <div class="card mb-4" style="padding: 15px;">
        <div class="card-header pb-0" style="margin-bottom: 20px;">
            <h6>Student Details</h6>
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
                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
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
                        <td class="text-center text-secondary text-s font-weight-bold">
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-student" data-toggle="modal" data-target="#editModal" data-id-number="{{ $student->id_no }}" data-first-name="{{ $student->stud_firstname }}" data-middle-name="{{ $student->stud_middlename }}" data-last-name="{{ $student->stud_lastname }}" data-email="{{ $student->email_add }}" title="Edit">
                            <span class="btn-icon-center text-warning"></span>
                            <i class="fa fa-pen color-danger"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-danger delete-student" data-id-number="{{ $student->id_no }}" title="Delete">
                            <span class="btn-icon-center text-danger"></span>
                            <i class="fa fa-trash color-danger"></i>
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


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Student Details</h5>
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
                    <input type="hidden" name="id_no" id="edit-id-number">
                    <div class="mb-3">
                        <label for="edit-id-no" class="col-form-label">ID Number:</label>
                        <input type="text" class="form-control" id="edit-id-no" name="id_no" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-first-name" class="col-form-label">First Name:</label>
                        <input type="text" class="form-control" id="edit-first-name" name="stud_firstname" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-middle-name" class="col-form-label">Middle Name:</label>
                        <input type="text" class="form-control" id="edit-middle-name" name="stud_middlename">
                    </div>
                    <div class="mb-3">
                        <label for="edit-last-name" class="col-form-label">Last Name:</label>
                        <input type="text" class="form-control" id="edit-last-name" name="stud_lastname" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="col-form-label">Email:</label>
                        <input type="text" class="form-control" id="edit-email" name="email_add" required>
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

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%">
                    <!-- Error message -->
                </div>
                    <div class="icon-box">
                        <i class="material-icon">!</i>
                    </div>
                        <h4 class="modal-title w-100">Delete Student?</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                        <div class="modal-body">
                            <p>Are you sure you want to permantly delete this student?</p>
                    </div>
                        <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST">
                            <input type="hidden" name="id" id="delete-student-id">
                            <button type="submit" class="btn btn-danger" id="delStudent">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

 @endsection


@section('scripts')
<!-- DataTables Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script>

// $(document).ready(function () {
//     $('#table').DataTable({
//         "language": {
//             "emptyTable": "<img src='{{ asset('assets/images/nodata.jpg') }}' alt='No Data' style='width: 50%; height: 50%; justify-content: center;'>"
//         }
//     });
// });

// Add click event listener for edit button
$('.edit-student').on('click', function () {
    const studId = $(this).data('id-number');
    const firstName = $(this).data('first-name');
    const middleName = $(this).data('middle-name');
    const lastName = $(this).data('last-name');
    const email = $(this).data('email');

    // Populate form fields with selected student's data
    $('#edit-id-number').val(studId);
    $('#edit-id-no').val(studId);
    $('#edit-first-name').val(firstName);
    $('#edit-middle-name').val(middleName);
    $('#edit-last-name').val(lastName);
    $('#edit-email').val(email);
    // Populate other form fields with data

    // Show the modal
    $('#editModal').modal('show');
});

    // Add submit event listener for the update form
    $('#editForm').on('submit', function (e) {
        e.preventDefault();

        $('#editBtn .spinner-border').show();

        // Submit the form via AJAX
        $.ajax({
            type: 'POST',
            url: '{{ route('students.update', ['stud_id' => '__id_no__']) }}'.replace('__id_no__', $('#edit-id-number').val()),
            data: $(this).serialize(),
            success: function (response) {
                $('#editBtn .spinner-border').hide();
                $(".alert-success").show().html("Student Details updated successfully!");
                setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/mis_student';
            }, 1000);
            },
            error: function (error) {
                console.error(error);
                $('#editBtn .spinner-border').hide();
                $(".alert-danger").show().html('Error updating student details');
            }
        });
    });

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

// Add click event listener for delete button
$('.delete-student').on('click', function () {
    const studId = $(this).data('id-number');

    // Show the delete confirmation modal
    $('#deleteModal').modal('show');

    // Set the student ID to be deleted in the form
    $('#delete-student-id').val(studId);
});

// Add submit event listener for the delete form
$('#deleteForm').on('submit', function (e) {
    e.preventDefault();

    $('#delStudent .spinner-border').show();

    // Submit the form via AJAX
    $.ajax({
        type: 'DELETE',
        url: '{{ route('delete.student') }}',
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
        data: $(this).serialize(),
        success: function (response) {
            $('#delStudent .spinner-border').hide();
            $(".alert-success").show().html("Student deleted successfully!");
            // Reload or update the page as necessary
            $('#deleteModal').modal('hide');
            // Redirect to the actual page
            window.location.href = '/mis_student';
        },
        error: function (error) {
            console.error(error);
            $('#delStudent .spinner-border').hide();
            $(".alert-danger").show().html('Error deleting student');
        }
    });
});



</script>
@endsection
