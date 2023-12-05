@extends('components.layout.home')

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

    <div class="col-md-12">
        <form method="POST" action="{{ route('adminpass') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Current Password:</label>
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
                <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password:</label>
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
                <label for="newpassword_confirmation" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password:</label>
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
            <p style="font-style: italic; font-weight: bold;">PS: Make sure to keep your new updated password.</p>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Change Password</button>
            </div>
        </form>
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

</script>

@endsection