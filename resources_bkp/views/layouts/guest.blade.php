<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/img/apnoka-ca.png') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

        <style>
            * {
                font-family: 'Poppins', sans-serif;
            }

            body {
                background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
                min-height: 100vh;
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            /* Modern login container with improved layout */
            .login-container {
                display: flex;
                height: 400px;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .login-card {
                display: flex;
                width: 100%;
                max-width: 1100px;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
                background: white;
            }

            /* Left side - Form section with refined styling */
            .login-form-section {
                flex: 1;
                padding: 45px 40px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                background: white;
            }

            /* Right side - Branding section with gradient and content */
            .login-branding-section {
                flex: 1;
                background: linear-gradient(135deg, #1a365d 0%, #2d5a8c 50%, #1e3a5f 100%);
                padding: 45px 40px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: flex-start;
                color: white;
                position: relative;
                overflow: hidden;
            }

            /* Decorative background elements */
            .login-branding-section::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 500px;
                height: 500px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 50%;
            }

            .login-branding-section::after {
                content: '';
                position: absolute;
                bottom: -30%;
                left: -30%;
                width: 400px;
                height: 400px;
                background: rgba(255, 255, 255, 0.03);
                border-radius: 50%;
            }

            .branding-content {
                position: relative;
                z-index: 1;
            }

            .branding-logo {
                width: 250px;
                margin-bottom: 25px;
                filter: brightness(0) invert(1);
            }

            .branding-title {
                font-family: 'Playfair Display', serif;
                font-size: 28px;
                font-weight: 700;
                /* margin-bottom: 10px; */
                line-height: 1.2;
            }

            .branding-subtitle {
                font-size: 14px;
                opacity: 0.9;
                line-height: 1.5;
                margin-bottom: 0;
            }

            .branding-features {
                position: relative;
                z-index: 1;
                margin-top: 30px;
            }

            .feature-item {
                display: flex;
                align-items: center;
                margin-bottom: 15px;
                font-size: 13px;
            }

            .feature-icon {
                width: 40px;
                height: 40px;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 15px;
                flex-shrink: 0;
            }

            .feature-icon i {
                color: white;
                font-size: 18px;
            }

            /* Logo styling */
            .logo {
                width: 90px;
            }

            .login-title {
                font-family: 'Playfair Display', serif;
                color: #1a365d;
                line-height: 1.2;
            }

            .login-subtitle {
                font-size: 14px;
                color: #6b7280;
                font-weight: 400;
            }

            /* Form styling improvements */
            .form-group {
                /* margin-bottom: 18px; */
            }

            .form-label {
                font-size: 13px;
                font-weight: 600;
                color: #374151;
                /* margin-bottom: 8px; */
                display: block;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-control {
                border: 2px solid #e5e7eb;
                border-radius: 10px;
                padding: 14px 16px;
                font-size: 14px;
                transition: all 0.3s ease;
                background: #f9fafb;
            }

            .form-control:focus {
                border-color: #2d5a8c;
                box-shadow: 0 0 0 4px rgba(45, 90, 140, 0.1);
                background: white;
            }

            .form-control::placeholder {
                color: #9ca3af;
            }

            .input-group-text {
                border: 2px solid #e5e7eb;
                background: #f9fafb;
                color: #6b7280;
                padding: 12px 16px;
            }

            .input-group .form-control {
                border-left: none;
            }

            .input-group .form-control:focus + .input-group-text,
            .input-group .input-group-text:has(+ .form-control:focus) {
                border-color: #2d5a8c;
                background: white;
            }

            /* Checkbox styling */
            .form-check-input {
                border: 2px solid #d1d5db;
                border-radius: 6px;
                width: 20px;
                height: 20px;
                cursor: pointer;
                transition: all 0.2s ease;
            }

            .form-check-input:checked {
                background-color: #2d5a8c;
                border-color: #2d5a8c;
            }

            .form-check-label {
                color: #6b7280;
                font-size: 14px;
                cursor: pointer;
                margin-left: 10px;
                font-weight: 500;
            }

            /* Button styling with hover effects */
            .btn-login {
                background: linear-gradient(135deg, #2d5a8c 0%, #1a365d 100%);
                border: none;
                border-radius: 10px;
                padding: 14px 24px;
                font-size: 15px;
                font-weight: 600;
                color: white;
                width: 100%;
                margin-top: 8px;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                box-shadow: 0 4px 15px rgba(45, 90, 140, 0.2);
            }

            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(45, 90, 140, 0.3);
                color: white;
            }

            .btn-login:active {
                transform: translateY(0);
            }

            /* Error message styling */
            .alert {
                border: none;
                border-radius: 10px;
                padding: 14px 16px;
                margin-bottom: 24px;
                font-size: 14px;
            }

            .alert-danger {
                background: #fee2e2;
                color: #991b1b;
            }

            .error-message {
                color: #dc2626;
                font-size: 13px;
                margin-top: 6px;
                font-weight: 500;
            }

            /* Responsive design */
            @media (max-width: 992px) {
                .login-card {
                    flex-direction: column;
                }

                .login-form-section {
                    padding: 40px 35px;
                }

                .login-branding-section {
                    padding: 40px 35px;
                    min-height: auto;
                }

                .branding-title {
                    font-size: 22px;
                }

                .login-title {
                    font-size: 26px;
                }
            }

            @media (max-width: 768px) {
                .login-container {
                    padding: 15px;
                }

                .login-card {
                    border-radius: 15px;
                }

                .login-form-section {
                    padding: 35px 25px;
                }

                .login-branding-section {
                    display: none;
                }

                .login-title {
                    font-size: 22px;
                }

                .login-subtitle {
                    font-size: 13px;
                    margin-bottom: 25px;
                }

                .logo {
                    width: 75px;
                    margin-bottom: 15px;
                }
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-card">
                <!-- Form Section -->
                <div class="login-form-section">
                    {{ $slot }}
                </div>

                <!-- Branding Section -->
                <div class="login-branding-section">
                    <div class="branding-content">
                        <img src="{{ asset('storage/img/ApnoKaCAcolor.svg') }}" alt="Apno Ka CA" class="branding-logo">
                        <p class="branding-subtitle">Apno Ka CA — your trusted platform for tax filing, GST, and financial compliance. Simplifying finance with expert CA support, smart tools, and secure services — making tax management easy, fast, and reliable.</p>
                    </div>

                    <div class="branding-features">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <span>Expert Financial Guidance</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <span>Secure & Reliable Platform</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <span>Real-time Updates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>