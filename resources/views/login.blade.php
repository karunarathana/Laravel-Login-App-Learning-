<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Page</title>
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }
        .success-message {
            color: #10b981;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: none;
            background-color: #ecfdf5;
            padding: 0.5rem;
            border-radius: 0.375rem;
            border-left: 4px solid #10b981;
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-8 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                <p class="text-blue-100">Sign in to your account to continue</p>
            </div>

            <div class="p-8">
                <form id="loginForm" class="space-y-6">
                    <div class="h-20">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-2 text-blue-500"></i>Email Address
                        </label>
                        <div class="relative">
                            <input type="email" id="email" required placeholder="you@example.com"
                                class="w-full h-10 pl-11 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">We'll never share your email with anyone else.</p>
                        <p class="error-message" id="email-error">Please enter a valid email address</p>
                    </div>
                    
                    <div class="h-26">
                        <div class="flex justify-between items-center mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                <i class="fas fa-lock mr-1 text-blue-500"></i>Password
                            </label>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <input type="password" id="password" required placeholder="Enter your password"
                                class="w-full h-10 pl-11 pr-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-key"></i>
                            </div>
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters long.</p>
                        <p class="error-message" id="password-error">Password must be at least 8 characters with one uppercase letter and one number</p>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Remember me
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-blue-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </button>
                </form>

                <div class="mt-8 mb-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">Or continue with</span>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-gray-600">
                        Don't have an account?
                        <a href="/register" class="font-medium text-blue-600 hover:text-blue-800 hover:underline ml-1">Sign up</a>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-white text-sm">
                &copy; 2023 NSK Tech Zone Register. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        
        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            const inputElement = document.getElementById(elementId.replace('-error', ''));
            
            errorElement.textContent = message;
            errorElement.style.display = 'block';
            inputElement.classList.add('border-red-500', 'shake');
            
            setTimeout(() => {
                inputElement.classList.remove('shake');
            }, 500);
        }
        
        function hideError(elementId) {
            const errorElement = document.getElementById(elementId);
            const inputElement = document.getElementById(elementId.replace('-error', ''));
            
            errorElement.style.display = 'none';
            inputElement.classList.remove('border-red-500');
        }
        
        function clearAllErrors() {
            hideError('email-error');
            hideError('password-error');
        }
        
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validatePassword(password) {
            const hasMinLength = password.length >= 8;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasNumber = /\d/.test(password);
            return hasMinLength && hasUpperCase && hasNumber;
        }
        
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        document.getElementById('email').addEventListener('input', function() {
            if (validateEmail(this.value)) {
                hideError('email-error');
            }
        });
        
        document.getElementById('password').addEventListener('input', function() {
            if (validatePassword(this.value)) {
                hideError('password-error');
            }
        });

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            clearAllErrors();
            
            let isValid = true;
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const submitBtn = this.querySelector('button[type="submit"]');
            
            if (!email) {
                showError('email-error', 'Email is required');
                isValid = false;
            } else if (!validateEmail(email)) {
                showError('email-error', 'Please enter a valid email address');
                isValid = false;
            }

            if (!password) {
                showError('password-error', 'Password is required');
                isValid = false;
            } else if (!validatePassword(password)) {
                showError('password-error', 'Password must be at least 8 characters with one uppercase letter and one number');
                isValid = false;
            }
            
            if (!isValid) {
                return;
            }
            
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...';
            submitBtn.disabled = true;
            
            const formData = {
                email: email,
                password: password,
                remember: document.getElementById('remember').checked
            };
            
            console.log('Login attempt:', { email, passwordLength: password.length });
            
            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch('http://127.0.0.1:8000/api-login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(formData)
                });
                
                console.log('*****************************');
                console.log('Backend Response:');
                const data = await response.json();
                console.log('API Response:', data);
                console.log('*****************************');
                
                if (data.message === 'Login successful') {
                    alert(`Login successful! Welcome back ${data.user?.userName || 'User'}.`);
                     submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }else if(data.message== 'Invalid password'){
                    showError('password-error', 'Invalid email or password')
                     submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
                else if(data.message== 'Invalid email address'){
                    showError('email-error', 'Email not registered')
                     submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
                else {
                    alert('An unexpected error occurred. Please try again later.');
                }
                
            } catch (error) {
                console.error('Network error:', error);
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
        
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.classList.add('ring-2', 'ring-blue-200');
            });
            
            input.addEventListener('blur', function () {
                this.parentElement.classList.remove('ring-2', 'ring-blue-200');
            });
        });
    </script>
</body>
</html>