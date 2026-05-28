@extends('backend.app')
@section('content')


    <div class="user-edit-page">
        <div class="user-edit-container">
            <!-- Page Header -->
            <div class="page-header fade-in-up">
                <h1 class="page-title">
                    <i class="bi bi-pencil-square"></i>
                    Edit User Account
                </h1>
                <p class="page-subtitle">Update user information and account settings</p>
                <nav class="breadcrumb-nav">
                    <a href="{{ route('users.index') }}" class="breadcrumb-link">
                        <i class="bi bi-people me-1"></i>Users
                    </a>
                    <span class="breadcrumb-separator">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                    <span class="breadcrumb-current">Edit User</span>
                </nav>
            </div>




            <div class="form-container fade-in-up">

                <div class="form-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                                <div>
                                    <strong>Please correct the following errors:</strong>
                                    <ul class="mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif


                    <form action="{{ route('users.update', Crypt::encryptString($user->id)) }}" method="POST"
                        id="userEditForm">
                        @csrf
                        @method('POST')

                        <div class="form-grid">

                            <div class="form-group full-width">
                                <label for="name" class="form-label required">
                                    <i class="bi bi-person me-1"></i>Full Name
                                </label>
                                <div class="input-group">
                                    <i class="input-icon bi bi-person"></i>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required placeholder="Enter full name">
                                </div>
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-help">
                                    <i class="bi bi-info-circle"></i>
                                    Update the user's complete name as it should appear in the system
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label for="email" class="form-label required">
                                    <i class="bi bi-envelope me-1"></i>Email Address
                                </label>
                                <div class="input-group">
                                    <i class="input-icon bi bi-envelope"></i>
                                    <input type="email" name="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required placeholder="Enter email address">
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-help">
                                    <i class="bi bi-info-circle"></i>
                                    This email will be used for login and system notifications
                                </div>
                            </div>
                        </div>

                        <div class="password-section">
                            <div class="password-section-title">
                                <i class="bi bi-shield-lock"></i>
                                Password Update
                            </div>
                            <div class="password-section-description">
                                Leave password fields blank to keep the current password unchanged
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="password" class="form-label optional">
                                        <i class="bi bi-lock me-1"></i>New Password
                                    </label>
                                    <div class="input-group">
                                        <i class="input-icon bi bi-lock"></i>
                                        <input type="password" name="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Enter new password">
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="password-strength" id="passwordStrength">
                                        <div class="strength-bar">
                                            <div class="strength-fill"></div>
                                        </div>
                                        <div class="strength-text">Password Strength</div>
                                    </div>
                                    <div class="form-help">
                                        <i class="bi bi-shield-check"></i>
                                        Use at least 8 characters with letters, numbers, and symbols
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label optional">
                                        <i class="bi bi-lock-fill me-1"></i>Confirm New Password
                                    </label>
                                    <div class="input-group">
                                        <i class="input-icon bi bi-lock-fill"></i>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control" placeholder="Confirm new password">
                                    </div>
                                    <div class="password-match" id="passwordMatch">
                                        <i class="bi bi-check-circle"></i>
                                        Passwords match
                                    </div>
                                    <div class="form-help">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Re-enter the new password to confirm
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        <span class="btn-text">Back to Users</span>
                    </a>
                    <button type="submit" form="userEditForm" class="btn btn-primary" id="submitBtn">
                        <i class="bi bi-save"></i>
                        <span class="btn-text">Update User</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('userEditForm');
            const submitBtn = document.getElementById('submitBtn');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const passwordStrength = document.getElementById('passwordStrength');
            const passwordMatch = document.getElementById('passwordMatch');

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);

                if (password.length > 0) {
                    passwordStrength.style.display = 'block';
                    passwordStrength.className = 'password-strength strength-' + strength.level;
                    passwordStrength.querySelector('.strength-text').textContent = strength.text;
                } else {
                    passwordStrength.style.display = 'none';
                }

                checkPasswordMatch();
            });

            confirmPasswordInput.addEventListener('input', checkPasswordMatch);

            function checkPasswordStrength(password) {
                let score = 0;

                if (password.length >= 8) score++;
                if (password.match(/[a-z]/)) score++;
                if (password.match(/[A-Z]/)) score++;
                if (password.match(/[0-9]/)) score++;
                if (password.match(/[^a-zA-Z0-9]/)) score++;

                if (score < 3) {
                    return {
                        level: 'weak',
                        text: 'Weak Password'
                    };
                } else if (score < 5) {
                    return {
                        level: 'medium',
                        text: 'Medium Password'
                    };
                } else {
                    return {
                        level: 'strong',
                        text: 'Strong Password'
                    };
                }
            }

            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (confirmPassword.length > 0 && password.length > 0) {
                    passwordMatch.style.display = 'block';

                    if (password === confirmPassword) {
                        passwordMatch.className = 'password-match match';
                        passwordMatch.innerHTML = '<i class="bi bi-check-circle"></i> Passwords match';
                    } else {
                        passwordMatch.className = 'password-match no-match';
                        passwordMatch.innerHTML = '<i class="bi bi-x-circle"></i> Passwords do not match';
                    }
                } else {
                    passwordMatch.style.display = 'none';
                }
            }


            form.addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (password && confirmPassword && password !== confirmPassword) {
                    e.preventDefault();
                    confirmPasswordInput.classList.add('is-invalid');
                    confirmPasswordInput.focus();
                    return;
                }

                submitBtn.classList.add('btn-loading');
                submitBtn.disabled = true;


                setTimeout(() => {
                    submitBtn.classList.remove('btn-loading');
                    submitBtn.disabled = false;
                }, 5000);
            });


            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() !== '') {
                        this.classList.add('is-valid');
                        this.classList.remove('is-invalid');
                    }
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        this.classList.remove('is-invalid');
                    }
                });
            });


            const emailInput = document.getElementById('email');
            emailInput.addEventListener('blur', function() {
                const email = this.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (email && emailRegex.test(email)) {
                    this.classList.add('is-valid');
                    this.classList.remove('is-invalid');
                } else if (email) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                }
            });


            const firstInput = form.querySelector('input');
            if (firstInput) {
                firstInput.focus();
            }

            let formChanged = false;
            const formInputs = form.querySelectorAll('input');
            formInputs.forEach(input => {
                input.addEventListener('input', function() {
                    formChanged = true;
                });
            });

            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            form.addEventListener('submit', function() {
                formChanged = false;
            });
        });
    </script>

@endsection
