<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>


    <!-- Title -->
    <h1 class="login-title text-center">Welcome Back!</h1>
    <p class="login-subtitle text-center">Log in to your account and continue reading</p>

    <!-- Session Status -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-exclamation-circle me-2"></i>Error!</strong>
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Login Form -->
    <form wire:submit="login">
        <!-- Email Address -->
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-envelope"></i>
                </span>
                <input
                    wire:model="form.email"
                    type="email"
                    class="form-control"
                    placeholder="your@email.com"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            @error('form.email')
                <div class="error-message"><i class="fas fa-info-circle me-1"></i>{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input
                    wire:model="form.password"
                    type="password"
                    class="form-control"
                    placeholder="••••••••"
                    id="passwordInput"
                    required
                    autocomplete="current-password"
                >
                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="togglePassword()"
                    style="border: 2px solid #e5e7eb; background: #f9fafb; color: #6b7280;"
                >
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('form.password')
                <div class="error-message"><i class="fas fa-info-circle me-1"></i>{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mt-4 mb-5">
            <input
                wire:model="form.remember"
                type="checkbox"
                class="form-check-input"
                id="rememberCheckbox"
            >
            <label class="form-check-label" for="rememberCheckbox">
                Remember me
            </label>
        </div>

        <!-- Login Button -->
        <button type="submit" class="btn btn-login">
            <i class="fas fa-sign-in-alt me-2"></i>Log In
        </button>
    </form>


</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>