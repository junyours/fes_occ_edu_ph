@extends('components.layout.home', ['class' => 'g-sidenav-show bg-gray-100'])

@section('content')
<link rel="stylesheet" href="{{ asset('assets1/css/dash.css') }}">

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
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Default Profile" class="rounded-circle" style="width: 200px; height: auto;">
                        <h4>Guidance Councelor</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body pt-3">
                    <!-- Bordered Tabs -->
                    <ul class="nav nav-tabs" id="myTabs">

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#profile-overview" role="tab" aria-controls="profile-overview" aria-selected="true">Overview</a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="edit-tab" data-toggle="tab" href="#profile-edit" role="tab" aria-controls="profile-edit" aria-selected="false">Edit Profile</a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="change-password-tab" data-toggle="tab" href="#profile-change-password" role="tab" aria-controls="profile-change-password" aria-selected="false">Change Password</a>
                        </li>

                    </ul>
                    <div class="tab-content" id="myTabsContent">

                    @if(Auth::check() && Auth::user()->user_type === 'Guidance')
                        <div class="tab-pane fade show active profile-overview" id="profile-overview" role="tabpanel" aria-labelledby="overview-tab">
                            <h4 class="card-title" style="margin-top: 20px;">Profile Details</h4>

                            <div class="row">
                            @if(Auth::user()->guidance)
                                <div class="col-lg-3 col-md-4 label"><h6>Full Name:</h6></div>
                                <div class="col-lg-9 col-md-8">{{ Auth::user()->guidance->gc_firstname }} {{ Auth::user()->guidance->gc_middlename }} {{ Auth::user()->guidance->gc_lastname }}</div>
                            </div>
                        @endif
                        </div>
                    @endif

                    <div class="tab-pane fade profile-edit pt-3" id="profile-edit" role="tabpanel" aria-labelledby="edit-tab">
                        <!-- Profile Edit Form -->
                        <form method="POST" action="{{ route('guidanceprofile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')


                            @if(Auth::check() && Auth::user()->user_type === 'Guidance')
                            <!-- First Name -->
                            @if(Auth::user()->guidance)
                            <div class="form-group row">

                                <label for="gc_firstname" class="col-md-4 col-lg-3 col-form-label">First Name:</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" class="form-control" id="gc_firstname" name="gc_firstname" value="{{ Auth::user()->guidance->gc_firstname }}">
                                </div>
                            </div>

                            <!-- Middle Name -->
                            <div class="form-group row">
                                <label for="gc_middlename" class="col-md-4 col-lg-3 col-form-label">Middle Name:</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" class="form-control" id="gc_middlename" name="gc_middlename" value="{{ Auth::user()->guidance->gc_middlename }}" placeholder="If No middle name leave it blank.">
                                </div>

                            </div>

                            <!-- Last Name -->
                            <div class="form-group row">
                                <label for="gc_lastname" class="col-md-4 col-lg-3 col-form-label">Last Name:</label>
                                <div class="col-md-8 col-lg-9">
                                    <input type="text" class="form-control" id="gc_lastname" name="gc_lastname" value="{{ Auth::user()->guidance->gc_lastname }}">
                                </div>
                            </div>
                            @endif
                            @endif

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form><!-- End Profile Edit Form -->
                    </div>


                    <div class="tab-pane fade pt-3" id="profile-change-password" role="tabpanel" aria-labelledby="change-password-tab">
                        <!-- Change Password Form -->
                        <div id="changePasswordFormContainer">
                        <form id="changePasswordForm" method="POST" action="{{ route('adminpass') }}" enctype="multipart/form-data">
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
</div>
</div>
</div>
</div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    setTimeout(function() {
        $("#success-alert").fadeOut("slow");
    }, 1000);

    setTimeout(function() {
        $("#error-alert").fadeOut("slow");
    }, 1000);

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
            if (password.length < 12) {
                passwordError.textContent = 'Password must be at least 12 characters.';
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
                window.location.href = '/guidance_profile';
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
