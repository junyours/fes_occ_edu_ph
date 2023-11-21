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
                    @if($info && $info->evaluation && $info->evaluation->status == 1)
                        <h6>{{ $info->program }} - {{ $info->year_level }}</h6>
                        <h6>Section: {{ $info->section }}</h6>
                    @else
                        <h6>No information</h6>
                    @endif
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
                            <form method="POST" action="{{ route('profile.changepass') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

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
    </div>
</div>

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

</script>

@endsection
