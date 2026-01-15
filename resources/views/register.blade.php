<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register</title>
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: none;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
    
            <div class="bg-gradient-to-r from-green-500 to-teal-600 p-8 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
                <p class="text-green-100">Join our community today</p>
            </div>

            <div class="p-8">
                <form id="registerForm" class="space-y-6">
                    <div class=" h-16">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-2 text-green-500"></i>Full Name
                        </label>
                        <div class="relative">
                            <input type="text" id="name" required placeholder="John Doe"
                                class="w-full h-10 pl-11 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-user-circle"></i>
                            </div>
                        </div>
                        <p class="error-message" id="name-error">Please enter your full name</p>
                    </div>

                    <div class="h-16">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-2 text-green-500"></i>Email Address
                        </label>
                        <div class="relative">
                            <input type="email" id="email" required placeholder="you@example.com"
                                class="w-full h-10 pl-11 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-at"></i>
                            </div>
                        </div>
                        <p class="error-message" id="email-error">Please enter a valid email address</p>
                    </div>

                    <div class="max-h-36">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2 text-green-500"></i>Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" required placeholder="Create a strong password"
                                class="w-full h-10 pl-11 pr-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-key"></i>
                            </div>
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="text-xs text-gray-500 mt-1 space-y-1">
                            <p class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-1 text-xs"></i> At least 8 characters</p>
                            <p class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-1 text-xs"></i> One uppercase letter</p>
                            <p class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-1 text-xs"></i> One number</p>
                        </div>
                        <p class="error-message" id="password-error">Password must meet all requirements</p>
                    </div>

                    <div class="h-16">
                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2 text-green-500"></i>Confirm Password
                        </label>
                        <div class="relative">
                            <input type="password" id="confirmPassword" required placeholder="Confirm your password"
                                class="w-full h-10 pl-11 pr-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-lock"></i>
                            </div>
                            <button type="button" id="toggleConfirmPassword"
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p class="error-message" id="confirmPassword-error">Passwords do not match</p>
                    </div>

                    <div class="flex items-start h-2">
                        <input type="checkbox" id="terms"
                            class="h-4 w-4 mt-1 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-700">
                            I agree to the <a href="#" class="text-green-600 hover:text-green-800 hover:underline">Terms of Service</a> and <a href="#" class="text-green-600 hover:text-green-800 hover:underline">Privacy Policy</a>
                        </label>
                    </div>
                    <p class="error-message" id="terms-error">You must agree to the terms and conditions</p>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white font-semibold py-3 px-4 rounded-lg hover:from-green-600 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300 shadow-md">
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </form>

                <div class="mt-8 mb-6 relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                    </div>
                </div>

                <div class="text-center">
                    <a href="#"
                        class="inline-block w-full bg-gray-100 text-gray-700 font-medium py-3 px-4 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In Instead
                    </a>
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

        document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const icon = this.querySelector('i');

            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                confirmPasswordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Form validation
        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = message;
            errorElement.style.display = 'block';
            document.getElementById(elementId.replace('-error', '')).classList.add('border-red-500');
        }

        function hideError(elementId) {
            const errorElement = document.getElementById(elementId);
            errorElement.style.display = 'none';
            document.getElementById(elementId.replace('-error', '')).classList.remove('border-red-500');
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

        // Real-time validation
        document.getElementById('name').addEventListener('input', function() {
            if (this.value.trim().length >= 2) {
                hideError('name-error');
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

        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            if (this.value === password) {
                hideError('confirmPassword-error');
            }
        });

        document.getElementById('terms').addEventListener('change', function() {
            if (this.checked) {
                hideError('terms-error');
            }
        });

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            let isValid = true;

            const name = document.getElementById('name').value.trim();
            if (name.length < 2) {
                showError('name-error', 'Name must be at least 2 characters');
                isValid = false;
            }

            const email = document.getElementById('email').value;
            if (!validateEmail(email)) {
                showError('email-error', 'Please enter a valid email address');
                isValid = false;
            }

            const password = document.getElementById('password').value;
            if (!validatePassword(password)) {
                showError('password-error', 'Password must be at least 8 characters with one uppercase letter and one number');
                isValid = false;
            }

            const confirmPassword = document.getElementById('confirmPassword').value;
            if (password !== confirmPassword) {
                showError('confirmPassword-error', 'Passwords do not match');
                isValid = false;
            }

            const terms = document.getElementById('terms').checked;
            if (!terms) {
                showError('terms-error', 'You must agree to the terms and conditions');
                isValid = false;
            }

            if (!isValid) {
                return;
            }

            const formData = {
                username: name,
                email: email,
                password: password,
            };

            console.log('*****************************');
            console.log('Register Form submitted');
            console.log('Form Data:', formData);
            console.log('*****************************');

            // Submit to backend
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Account...';
            submitBtn.disabled = true;

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch('http://127.0.0.1:8000/api-register', {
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
                console.log(data);
                console.log('*****************************');

                if (data.message === 'Registration Successful') {
                    alert(`Account created successfully! Welcome ${data.user?.userName || userName}!`);
                }else if(data.message === 'Username already taken'){
                    showError('name-error', 'Already taken username');
                    isValid = false;
                }
                 else {
                    alert(data.message || 'Registration failed!');
                }

            } catch (error) {
                console.error('Registration error:', error);
                alert('Something went wrong, please try again.');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function () {
                this.parentElement.classList.add('ring-2', 'ring-green-200');
            });

            input.addEventListener('blur', function () {
                this.parentElement.classList.remove('ring-2', 'ring-green-200');
            });
        });
    </script>
</body>
</html>