@extends('components.layout.home')

@section('content')
<link rel="stylesheet" href="//cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/department.css') }}">
<div class="container-fluid py-4">
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-rounded btn-primary" style="margin-bottom: 20px; margin-right: 20px;" data-toggle="modal" data-target="#user">
            <span class="btn-icon-left text-info"><i class="fa fa-plus color-info"></i></span>
            Add User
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
            <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between">
                <h6>User Details</h6>
                <form action="{{ route('send') }}" method="POST" id="send-form">
                    @csrf 
                    <button type="button" class="btn btn-rounded btn-outline-primary" style="margin-bottom: 10px; margin-left: 450%;" data-toggle="modal" data-target="#sendAll">Send All</button>
                </form>
                <button type="button" class="btn btn-rounded btn-outline-primary" id="send-selected-button" data-toggle="modal" data-target="#sendSelected" style="margin-bottom: 10px; margin-right: 10px;">Send Selected</button>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">ID Number</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">User Type</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Action</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7" scope="col">Select</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr data-department-id="{{ $user->id }}">
                                <td scope="row" class="text-center text-secondary text-s font-weight-bold">{{ $loop->iteration }}</td>
                                <td class="text-center text-secondary text-s font-weight-bold">{{ $user->id_number }}</td>
                                <td class="text-center text-secondary text-s font-weight-bold">{{ $user->user_type }}</td>
                                <td class="text-center text-secondary text-s font-weight-bold">
                                    @if($user->user_type == "Student")
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-info send-sms" data-toggle="modal" data-target="#sendModal" data-id-number="{{ $user->id_number }}" title="Send">
                                        <span class="btn-icon-center text-info"></span>
                                        <i class="fa fa-inbox color-info"></i>
                                    </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-warning edit-user" data-toggle="modal" data-target="#editModal" data-user-id="{{ $user->id }}" data-id-number="{{ $user->id_number }}" data-user-type="{{ $user->user_type }}">
                                        <span class="btn-icon-center text-warning"></span>
                                        <i class="fa fa-pen color-danger"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-rounded btn-outline-danger archive-user" data-toggle="modal" data-target="#archiveModal" data-user-id="{{ $user->id }}">
                                        <span class="btn-icon-center text-danger"></span>
                                        <i class="fa fa-archive color-danger"></i>
                                    </button>
                                </td>
                                <td class="text-center text-secondary text-s font-weight-bold">
                                    <input type="checkbox" class="select-checkbox" name="selected_users[]" value="{{ $user->id }}" id="users-{{ $user->id }}">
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

<!-- ADD USER -->
<div class="modal fade" id="user" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('users.store') }}" method="POST" id="userForm">
                    @csrf
                    <div class="mb-3">
                        <label for="user_type">User Type</label>
                        <select class="form-control" name="user_type" id="user_type">
                            <option value="" disabled selected>Select User Type</option>
                            <option value="Admin">Admin</option>
                            <option value="Student">Student</option>
                            <option value="Program Head">Program Head</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_number" class="col-form-label">ID Number:</label>
                        <input type="text" class="form-control" id="id_number" name="id_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password" class="form-control password-input" required disabled>
                        <div id="password-error" class="text-danger"></div>
                    </div>
                    <div class="mb-3" id="departments" style="display: none;">
                        <label for="department" class="col-form-label">Department:</label>
                        <select class="form-control" name="department" id="department" required>
                            <option value="" disabled selected>Select Department</option>
                            @foreach($dept as $department)
                            <option value="{{ $department->program }}">{{ $department->program }}</option>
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

<!-- EDIT USER MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="alert alert-success" style="display: none; width: 100%;">
                <!-- Success message -->
            </div>

            <div class="alert alert-danger" style="display: none; width: 100%;">
                <!-- Error message -->
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit-user-id">
                    <div class="mb-3">
                        <label for="edit-user-type">User Type</label>
                        <select class="form-control" name="user_type" id="edit-user-type">
                            <option value="" disabled selected>Select User Type</option>
                            <option value="Admin">Admin</option>
                            <option value="Student">Student</option>
                            <option value="Program Head">Program Head</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-idnum" class="col-form-label">ID Number:</label>
                        <input type="text" class="form-control" id="edit-idnum" name="id_number" required>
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
                <h4 class="modal-title w-100">Archiving User?</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to archive this user?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form id="archiveForm" method="POST">
                    @csrf
                    @method('GET')
                    <input type="hidden" name="id" id="archive-user-id">
                    <button type="submit" class="btn btn-danger" id="archiveBtn">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Archive
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SEND ONE BY ONE-->
<div class="modal fade" id="sendModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message -->
                </div>
                <h4 class="modal-title w-100">Send To Email</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to send this user the account credential?</p>
            </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <form id="sendEmailForm" action="/send-credentials" method="POST">
                    @csrf
                    <input type="hidden" id="idNumber" name="id_number">
                    <button type="submit" class="btn btn-primary confirm-send-sms">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- SEND SELECTED-->
<div class="modal fade" id="sendSelected" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message -->
                </div>
                <h4 class="modal-title w-100">Send To Selected Users</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to send the account credentials to this selected data?</p>
            </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="hidden" name="id_number">
                    <button type="button" class="btn btn-primary" id="confirmSendSelected">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>    
                    Send</button>
            </div>
        </div>
    </div>
</div>


<!-- SEND ALL-->
<div class="modal fade" id="sendAll" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-confirm" role="document">
        <div class="modal-content">
            <div class="modal-header flex-column">
                <div class="alert alert-success" style="display: none; width: 100%;">
                    <!-- Success message -->
                </div>

                <div class="alert alert-danger" style="display: none; width: 100%;">
                    <!-- Error message -->
                </div>
                <h4 class="modal-title w-100">Send To All Users?</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to send the account credentials to all users?</p>
            </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmAll">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none;"></span>    
                    Send</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- DataTables Script -->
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

setTimeout(function () {
    $("#success-alert").fadeOut("slow");
}, 1000);

setTimeout(function () {
    $("#error-alert").fadeOut("slow");
}, 1000);

document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const passwordError = document.getElementById('password-error');
    const userForm = document.getElementById('password');

    passwordInput.addEventListener('input', function () {
        const password = passwordInput.value;
        if (password.length < 6) {
            passwordError.textContent = 'Password must be at least 6 characters.';
            userForm.classList.add('was-validated');
        } else {
            passwordError.textContent = '';
            userForm.classList.remove('was-validated');
        }
    });

    passwordInput.addEventListener('focus', function () {
        passwordError.textContent = '';
        userForm.classList.remove('was-validated');
    });
});


$(document).ready(function () {
    $('#user_type').change(function () {
        const selectedUserType = $(this).val();
        const departmentSelect = $('#department');

        if (selectedUserType === 'Program Head') {
            departmentSelect.attr('required', true);
            $('#departments').show();
        } else {
            departmentSelect.removeAttr('required');
            $('#departments').hide();
        }
    });
});


const userTypeSelect = document.getElementById('user_type');
const passwordInput = document.getElementById('password');

function togglePasswordInput() {
    if (userTypeSelect.value === 'Student') {
        passwordInput.setAttribute('disabled', 'true');
    } else {
        passwordInput.removeAttribute('disabled');
    }
}

userTypeSelect.addEventListener('change', togglePasswordInput);

togglePasswordInput();



// Handle Edit USER Modal
$(document).on('click', '.edit-user', function () {
    const userId = $(this).data('user-id');
    const idnum = $(this).data('id-number');
    const usertype = $(this).data('user-type');

    $('#edit-user-id').val(userId);
    $('#edit-idnum').val(idnum);
    $('#edit-user-type').val(usertype);
});

$('#editForm').submit(function (event) {
    event.preventDefault();
    // console.log("Edit form submitted!");
    const form = $(this);
    const formData = form.serialize();
    const userId = $('#edit-user-id').val();
    const idnum = $('#edit-idnum').val();
    const usertype = $('#edit-user-type').val();

    // Show the loading spinner
    $('#editBtn .spinner-border').show();

    $.ajax({
        url: `/user/${userId}`,
        method: 'PUT',
        data: formData,
        success: function (response) {

            $('#editBtn .spinner-border').hide();
            // console.log(response);
            const idnum = $('#edit-idnum').val();
            const usertype = $('#edit-user-type').val();

            $(`tr[data-user-id="${userId}"] td:nth-child(2)`).text(usertype);
            $(`tr[data-user-id="${userId}"] td:nth-child(3)`).text(idnum);

            $(".alert-success").show().html("User update successfully!");

            setTimeout(function () {
                window.location.href = '/user';
            }, 1000);

        },
        error: function (error) {
            $('#editBtn .spinner-border').hide();
            $(".alert-danger").show().html("An error occurred!");
        }
    });
});


// Handle Archive User Modal
$(document).on('click', '.archive-user', function () {
    const userId = $(this).data('user-id');
    $('#archive-user-id').val(userId);
});

$('#archiveForm').submit(function (event) {
    event.preventDefault();
    const form = $(this);
    const formData = form.serialize();
    const userId = $('#archive-user-id').val();

    // Show the loading spinner
    $('#archiveBtn .spinner-border').show();

    $.ajax({
        url: `/user/${userId}/archive`,
        method: 'GET',
        data: formData,
        success: function (response) {
            // Hide the loading spinner
            $('#archiveBtn .spinner-border').hide();

            console.log(response);
            $(".alert-success").show().html("User archived successfully!");
            setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/user';
            }, 1000);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            // Hide the loading spinner
            $('#archiveBtn .spinner-border').hide();

            // Handle error
            console.error('AJAX error:', textStatus, errorThrown);
            $(".alert-danger").show().html("An error occurred!");
        }
    });
});

//SEND ON BY ONE
$('.send-sms').click(function () {
    var idNumber = $(this).data('id-number');
    $('#idNumber').val(idNumber);
    $('#sendModal').modal('show');
});

$('#sendEmailForm').submit(function (event) {
    event.preventDefault();
    var formData = $(this).serialize();
    var idNumber = $('#idNumber').val();

    // Show the loading spinner
    $('#sendModal .spinner-border').show();

    $.ajax({
        url: `/send-credentials/${idNumber}`,
        method: 'POST',
        data: formData,
        success: function (response) {
            // Hide the loading spinner
            $('#sendModal .spinner-border').hide();

            if (response.message === 'Email sent successfully') {
                $(".alert-success").show().html("Email sent successfully!");
                setTimeout(function () {
                    window.location.href = '/user';
                }, 1000);
            } else {
                $(".alert-danger").show().html("An error occurred.");
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('AJAX error:', textStatus, errorThrown);
            $('#sendModal .spinner-border').hide();
            $('#sendModal .alert-danger').show();
        }
    });
});


//SEND TO THE SELECTED DATA
var selectedUserIds = [];

// Handle the "Send Selected" button click event
$('#send-selected-button').click(function () {
    // Reset the array when the button is clicked
    selectedUserIds = [];

    // Iterate over the selected checkboxes and collect their values
    $('.select-checkbox:checked').each(function () {
        selectedUserIds.push($(this).val());
    });

    // Check if any checkboxes are selected
    if (selectedUserIds.length > 0) {
        // Display the confirmation modal
        $('#sendSelected').modal('show')
    } else {
        $(".alert-danger").show().html("Please select at least one user to send.");
    }
});

// Handle the "Send" button click in the confirmation modal
$('#confirmSendSelected').click(function () {
    $(this).find('.spinner-border').show();

    // Send the selected user IDs to your Laravel route for sending emails
    $.ajax({
        url: '/selected',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            _method: 'POST',
            selectedUserIds: selectedUserIds
        }
    })
    .done(function (response) {
        console.log(response); // Log the response to the console for debugging
        $('#confirmSendSelected .spinner-border').hide();
        if (response.message === 'Credentials sent successfully') {
            $(".alert-success").show().html("Selected data sent successfully!");
            setTimeout(function () {
                window.location.href = '/user';
            }, 1000);
        } else {
            $(".alert-danger").show().html("An error occurred.");
        }
    })
    .fail(function (jqXHR, textStatus, errorThrown) {
        console.error('AJAX error:', textStatus, errorThrown);
        $(".alert-danger").show().html("An error occurred.");
    });
});


$(document).ready(function () {
    // When the "Send All" button is clicked, show the modal
    $('#send-form button[data-target="#sendAll"]').click(function () {
        $('#sendAll').modal('show');
    });

    // When the "Send" button in the modal is clicked, show the spinner and submit the form
    $('#confirmAll').click(function () {
        // Show the spinner
        $(this).find('.spinner-border').show();

        // Submit the form
        $('#send-form').submit();
    });
});


</script>

@endsection