@extends('student_dash.stud_home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')

<div class="container-fluid py-4">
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
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                    <img src="{{ asset('assets/images/avatar/1.png') }}" alt="Default Profile" class="rounded-circle" style="margin-bottom: 10px;">
                        <h6>Student</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body pt-3">
                    <!-- Bordered Tabs -->
                    <ul class="nav nav-tabs nav-tabs-bordered">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#profile-overview">Overview</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#change-password">Change Password</a>
                        </li>
                        <!-- Add other tab buttons here -->
                    </ul>
                    <div class="tab-content pt-2">
                        <div class="tab-pane fade show active profile-overview" id="profile-overview">
                            <h5 class="card-title" style="margin-top: 10px;">Profile Details</h5>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label" style="font-size: 15px;">Full Name:</div>
                                <div class="col-lg-9 col-md-8">
                                    @if(isset($info->stud_firstname))
                                        {{ $info->stud_firstname }}
                                    @endif
                                    @if(isset($info->stud_middlename))
                                        {{ $info->stud_middlename }}
                                    @endif
                                    @if(isset($info->stud_lastname))
                                        {{ $info->stud_lastname }}
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 label" style="font-size: 15px;">Email:</div>
                                <div class="col-lg-9 col-md-8">
                                    @if(isset($info->email_add))
                                        {{ $info->email_add }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade pt-3" id="change-password">
                            <!-- Change Password Form -->
                            <div id="changePasswordFormContainer">
                            <form id="changePasswordForm" method="POST" action="{{ route('profile.changepass') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div id="success-alert" class="alert alert-success" style="display: none;"></div>
                                <div id="error-alert" class="alert alert-danger" style="display: none;"></div>

                                <div class="form-group row">
                                    <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="input-group">
                                            <input name="current_password" type="password" class="form-control" id="current_password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button" id="toggle-current-password">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="input-group">
                                            <input name="newpassword" type="password" class="form-control" id="newPassword" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button" id="toggle-new-password">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="newPassword-error" class="text-danger"></div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="newpassword_confirmation" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                                    <div class="col-md-8 col-lg-9">
                                        <div class="input-group">
                                            <input name="newpassword_confirmation" type="password" class="form-control" id="newpassword_confirmation" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button" id="toggle-confirm-password">
                                                    <i class="fas fa-eye-slash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p style="font-style: italic;">PS: Make sure to keep your new updated password for you to access the next Faculty Evaluation.</p>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Change Password</button>
                                </div>
                            </form><!-- End Change Password Form -->
                        </div>
                    </div>
                    </div><!-- End Bordered Tabs -->
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Enrolled Subjects</h5>

                    <!-- Table with stripped rows -->
                    <table class="table table-hover" id="table" style="width: 100%">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">#</th>
                                <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Subject</th>
                                <th scope="col" class="text-center text-uppercase text-secondary text-xs font-weight-bolder opacity-7">Instructor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($subs)
                                @foreach ($subs as $row)
                                    <tr>
                                        <td class='text-center text-secondary text-s font-weight-bold'>{{ $loop->iteration }}</td>
                                        <td class='text-left text-secondary text-s font-weight-bold'>
                                            {{ $row->subject }}
                                        </td>
                                        <td class='text-center text-secondary text-s font-weight-bold'>
                                            {{ $row->faculty }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center">No enrolled subjects found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <!-- End Table with stripped rows -->
                </div>
            </div>
        </div>

        <div class="col-xl-12" style="margin-top: 10px;">
            <div class="card mb-4" style="padding: 15px;">
                <div class="card-header pb-0" style="margin-bottom: 20px; justify-content: space-between;">
                    <h6>Grade</h6>
                    <p style="margin-left: 30px; font-size: 13px;">NOTE: Grades are only visible once they have been officially released by the registrar. Additionally, it's important to ensure that you have evaluated all your subject instructors to access your grade.</p>
                </div>
                @if ($gradelist->isEmpty())
                <div class="text-center">
                    <img src="{{ asset('assets/images/nodata.jpg') }}" alt="No Data Image" style="width: 50%; height: 50%" />
                </div>
                @else
                <div class="row">
                @foreach ($gradelist as $eval)
                    <div class="col-md-4">
                    <a href="#" class="open-subgrade-modal" data-sy="{{ $eval->school_year }}" data-sem="{{ $eval->semester }}">
                        <div class="eval_card text-center">
                                <div class="card-icon rounded-circle folder-open">
                                    <i class="fas fa-folder-open" style="font-size: 70px;"></i>
                                </div>
                                <h6 class="desc" style="font-size: 15px; margin-top: 10px;">
                                    {{ $eval->school_year }} - {{ $eval->semester }} Semester
                                </h6>
                            </div>
                        </a>
                    </div>
                @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- <div class="modal fade" id="subgradeModal" tabindex="-1" role="dialog" aria-labelledby="sectionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sectionsModalLabel">Grade Sheet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body overflow-auto">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class='text-center'>Section</th>
                            <th class='text-center'>Instructor</th>
                            <th class='text-center'>Subject Code</th>
                            <th class='text-center'>Subject</th>
                            <th class='text-center'>Midterm</th>
                            <th class='text-center'>Final</th>
                            <th class='text-center'>Final Rating</th>
                            <th class='text-center'>Remarks</th>
                        </tr>
                    </thead>
                    <tbody id="subgradeContent">
                        Content will be dynamically added here using JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div> -->

@endsection

@section('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        setTimeout(function () {
            $("#success-alert").fadeOut("slow");
        }, 1000);

        setTimeout(function () {
            $("#error-alert").fadeOut("slow");
        }, 1000);
    });

// JavaScript to toggle password visibility
const toggleCurrentPassword = document.getElementById('toggle-current-password');
const currentPasswordInput = document.getElementById('current_password');

toggleCurrentPassword.addEventListener('click', function () {
    const isCurrentPasswordVisible = currentPasswordInput.getAttribute('type') === 'text';
    currentPasswordInput.setAttribute('type', isCurrentPasswordVisible ? 'password' : 'text');
    this.innerHTML = isCurrentPasswordVisible ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
});

// Additional JavaScript to toggle new password visibility
const toggleNewPassword = document.getElementById('toggle-new-password');
const newPasswordInput = document.getElementById('newPassword');

toggleNewPassword.addEventListener('click', function () {
    const isNewPasswordVisible = newPasswordInput.getAttribute('type') === 'text';
    newPasswordInput.setAttribute('type', isNewPasswordVisible ? 'password' : 'text');
    this.innerHTML = isNewPasswordVisible ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
});

const toggleConfirmPassword = document.getElementById('toggle-confirm-password');
const confirmPasswordInput = document.getElementById('newpassword_confirmation');

toggleConfirmPassword.addEventListener('click', function () {
    const isCurrentPasswordVisible = confirmPasswordInput.getAttribute('type') === 'text';
    confirmPasswordInput.setAttribute('type', isCurrentPasswordVisible ? 'password' : 'text');
    this.innerHTML = isCurrentPasswordVisible ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
});


document.addEventListener('DOMContentLoaded', function () {
    // Function to handle password validation
    function handlePasswordValidation(passwordInput, passwordError, userForm) {
        passwordInput.addEventListener('input', function () {
            const password = passwordInput.value;
            if (password.length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters.';
                passwordInput.classList.add('is-invalid'); // Add a class for red border
                userForm.classList.add('was-validated');
            } else {
                passwordError.textContent = '';
                passwordInput.classList.remove('is-invalid'); // Remove the class
                userForm.classList.remove('was-validated');
            }
        });

        passwordInput.addEventListener('focus', function () {
            passwordError.textContent = '';
            passwordInput.classList.remove('is-invalid'); // Remove the class on focus
            userForm.classList.remove('was-validated');
        });
    }

    const newPasswordInput = document.getElementById('newPassword');
    const newPasswordError = document.getElementById('newPassword-error');
    const newPasswordForm = document.getElementById('newPassword-form');

    // Apply password validation logic to each password field
    handlePasswordValidation(newPasswordInput, newPasswordError, newPasswordForm);
});

function numberFormat(number, decimals) {
    return parseFloat(number).toFixed(decimals);
}


// $(document).ready(function () {
//     // Handle click event for opening the modal
//     $('.open-subgrade-modal').on('click', function () {
//         // Clear previous content
//         $('#subgradeContent').empty();

//         // Get data attributes
//         var schoolYear = $(this).data('sy');
//         var semester = $(this).data('sem');

//         // Make an Ajax request to fetch subgrades
//         $.ajax({
//             url: "{{ route('subGrade') }}",
//             method: 'GET',
//             data: {
//                 schoolYear: schoolYear,
//                 semester: semester
//             },
//             success: function (response) {
//                 // Iterate through the response and append rows to the table
//                 $.each(response, function (index, subGrade) {
//                     var passOrFailClass = subGrade.passOrFail == 'Passed' ? 'text-success' : 'text-danger';
//                     var row = "<tr><td class='text-center'>" + subGrade.section + "</td><td class='text-center'>" + subGrade.faculty + "</td><td class='text-center'>" + subGrade.subject_code + "</td><td class='text-center'>" + subGrade.subject + "</td><td class='text-center'>" + subGrade.midterm + "</td><td class='text-center'>" + subGrade.final + "</td><td class='text-center'>" + numberFormat(subGrade.average_grade, 1) + "</td><td class='text-center " + passOrFailClass + "'>" + subGrade.passOrFail + "</td></tr>";
//                     $("#subgradeContent").append(row);
//                 });

//                 // Open the modal
//                 $('#subgradeModal').modal('show');
//             },
//             error: function (error) {
//                 console.error('Error fetching subgrades:', error);
//             }
//         });

//         return false; // Prevent default link behavior
//     });
// });

$(document).ready(function() {
        $('.open-subgrade-modal').on('click', function(e) {
            e.preventDefault(); // Prevent the default link behavior
            var schoolYear = $(this).data('sy');
            var semester = $(this).data('sem');
            window.location.href = "{{ route('gradesheet') }}?school_year=" + schoolYear + "&semester=" + semester;
        });
    });

$(document).ready(function() {
    $('#changePasswordForm').submit(function(event) {
        event.preventDefault(); // Prevent the default form submission

        var formData = $(this).serialize(); // Serialize form data

        $.ajax({
            url: $(this).attr('action'), // Form action URL
            method: $(this).attr('method'), // Form method (POST)
            data: formData, // Form data
            success: function(response) {
                $('#success-alert').text(response.success).show(); // Display success message
                $('#error-alert').hide(); // Hide error message
                setTimeout(function () {
                // Redirect to the actual page
                window.location.href = '/stud-profile';
            }, 1000);
            },
            error: function(xhr, status, error) {
                var errorMessage = xhr.responseJSON.error;
                $('#error-alert').text(errorMessage).show(); // Display error message
                $('#success-alert').hide(); // Hide success message
            }
        });
    });
});

</script>

@endsection

