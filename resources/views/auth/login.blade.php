<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modern Animated Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        overflow: hidden;
        position: relative;
    }

    /* Animated Background */
    .bg-animation {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
    }

    @keyframes move {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
            border-radius: 0;
        }
        100% {
            transform: translateY(-1000px) rotate(720deg);
            opacity: 0;
            border-radius: 50%;
        }
    }

    /* Login Container */
    .login-container {
        background: #ffffff;
        color: #333;
        border-radius: 20px;
        padding: 40px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid #eee;
        position: relative;
        z-index: 2;
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        font-size: 2.5em;
        margin-bottom: 10px;
        color: #222;
        animation: fadeInDown 0.8s ease-out;
    }

    .login-header p {
        color: #666;
        font-size: 1.1em;
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-group input {
        width: 100%;
        padding: 15px 20px 15px 50px;
        background: #f9f9f9;
        border: 1px solid #ccc;
        border-radius: 50px;
        color: #333;
        font-size: 16px;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-group input::placeholder {
        color: #999;
    }

    .form-group input:focus {
        background: #fff;
        border-color: #999;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-group i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 18px;
        transition: all 0.3s ease;
    }

    .form-group input:focus + i {
        color: #333;
        transform: translateY(-50%) scale(1.1);
    }

    /* Password Toggle */
    .password-toggle {
        position: absolute;
        right: 50px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .password-toggle:hover {
        color: #333;
        transform: translateY(-50%) scale(1.1);
    }

    /* Remember Me & Forgot Password */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        color: #444;
        font-size: 14px;
    }

    .remember-me {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .remember-me input[type="checkbox"] {
        margin-right: 8px;
        cursor: pointer;
    }

    .forgot-password {
        color: #666;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .forgot-password:hover {
        color: #000;
        text-decoration: underline;
    }

    /* Login Button */
    .login-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #0a0f2a 0%, #1c1f2b 50%, #2a2f3b 100%);
        border: none;
        border-radius: 50px;
        color: white;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .login-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }

    .login-btn:hover::before {
        left: 100%;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    /* Loading Spinner */
    .spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Sign Up Link */
    .signup-link {
        text-align: center;
        margin-top: 30px;
        color: #666;
    }

    .signup-link a {
        color: #333;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .signup-link a:hover {
        text-decoration: underline;
        transform: scale(1.05);
        display: inline-block;
    }

    /* Error/Success Messages */
    .message {
        padding: 12px 20px;
        border-radius: 50px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 500;
        animation: slideInMessage 0.3s ease-out;
        display: none;
        font-size: 14px;
    }

    .message.error {
        background: rgba(255, 59, 48, 0.2);
        border: 1px solid rgba(255, 59, 48, 0.5);
        color: #ff3b30;
    }

    .message.success {
        background: rgba(52, 199, 89, 0.2);
        border: 1px solid rgba(52, 199, 89, 0.5);
        color: #34c759;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .login-container {
            padding: 30px 20px;
            margin: 20px;
        }

        .login-header h1 {
            font-size: 2em;
        }
    }
</style>

</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-user-circle"></i></h1>
            <p>Selamat Datang Kembali!</p>
        </div>

        <!-- Message Display -->
        <div id="message" class="message"></div>

        <!-- Login Form -->
        <form id="loginForm">
            @csrf
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Email Anda" value="{{ old('email') }}" required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
                <span class="password-toggle" onclick="togglePassword()">
                    <i class="fas fa-eye" id="toggleIcon"></i>
                </span>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>
                <a href="" class="forgot-password">Lupa password?</a>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
                <span id="btnText">Masuk</span>
                <div class="spinner" id="spinner"></div>
            </button>
        </form>

        <div class="signup-link">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Show Message
        function showMessage(text, type) {
            const messageEl = document.getElementById('message');
            messageEl.textContent = text;
            messageEl.className = `message ${type}`;
            messageEl.style.display = 'block';
            
            setTimeout(() => {
                messageEl.style.display = 'none';
            }, 3000);
        }

        // Form Submission with AJAX
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btnText = document.getElementById('btnText');
            const spinner = document.getElementById('spinner');
            const loginBtn = document.getElementById('loginBtn');
            const formData = new FormData(this);
            
            // Show loading
            btnText.style.display = 'none';
            spinner.style.display = 'block';
            loginBtn.disabled = true;
            
            try {
                const response = await fetch('{{ route('login') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token')
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Show success message
                    showMessage(data.message, 'success');
                    
                    // Wait for 1.5 seconds before redirect
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                } else {
                    // Show error message
                    showMessage(data.message, 'error');
                    
                    // Reset button
                    btnText.style.display = 'block';
                    spinner.style.display = 'none';
                    loginBtn.disabled = false;
                }

                
            } catch (error) {
                showMessage('Terjadi kesalahan. Silakan coba lagi.', 'error');
                
                // Reset button
                btnText.style.display = 'block';
                spinner.style.display = 'none';
                loginBtn.disabled = false;
            }
        });

        // Add input animations
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Display Laravel validation errors if any (for non-AJAX requests)
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                const firstError = Object.values({{ $errors->getMessages() }})[0][0];
                showMessage(firstError, 'error');
            });
        @endif

        // Display Laravel status messages if any
        @if (session('status'))
            document.addEventListener('DOMContentLoaded', function() {
                showMessage("{{ session('status') }}", 'success');
            });
        @endif
    </script>
</body>
</html>