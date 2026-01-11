<?php
session_start();
require_once 'db_connection.php'; // Adjust to '../db_connection.php' if in parent directory

// Handle registration
if (isset($_POST['register'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $register_error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $register_error = "Passwords do not match.";
    } else {
        // Check if username exists
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $register_error = "Username already exists.";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $hashed_password);

            if ($stmt->execute()) {
                $register_success = "Registration successful! You can now login.";
            } else {
                $register_error = "Registration failed. Try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="Shortcut Icon" type="image/png" href="QuickSeanLogo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - QuickSean</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            --gradient-primary: linear-gradient(135deg, #1e3c72 0%, #2a5298 25%, #1c3f6e 50%, #0f2b4d 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        body {
            min-height: 100vh;
            background: var(--gradient-primary);
            overflow-x: hidden;
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('landscapebg.png') no-repeat center center / cover;
            z-index: -1;
            opacity: 0.3;
            animation: slowPan 30s infinite alternate ease-in-out;
        }

        @keyframes slowPan {
            0% {
                transform: scale(1) translateX(0) translateY(0);
            }

            50% {
                transform: scale(1.05) translateX(-10px) translateY(-10px);
            }

            100% {
                transform: scale(1) translateX(10px) translateY(10px);
            }
        }

        .glass-container {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            border-radius: 24px;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            color: white;
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .glass-button {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(29, 78, 216, 0.8));
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-button:hover {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(29, 78, 216, 0.9));
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .glass-button:active {
            transform: translateY(0);
        }

        .glass-success-button {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.8), rgba(5, 150, 105, 0.8));
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-success-button:hover {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .glass-button-secondary {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-button-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .glass-button-secondary:active {
            transform: translateY(0);
        }

        .text-glow {
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.7);
        }

        .success-glow {
            text-shadow: 0 0 10px rgba(16, 185, 129, 0.7);
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: -1;
        }

        /* Password strength indicator */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-0 {
            width: 20%;
            background: #ef4444;
        }

        .strength-1 {
            width: 40%;
            background: #f59e0b;
        }

        .strength-2 {
            width: 60%;
            background: #eab308;
        }

        .strength-3 {
            width: 80%;
            background: #84cc16;
        }

        .strength-4 {
            width: 100%;
            background: #10b981;
        }

        /* Validation checkmarks */
        .validation-check {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            text-align: center;
            line-height: 20px;
            margin-right: 8px;
            transition: all 0.3s ease;
        }

        .validation-check.valid {
            background: #10b981;
        }

        .validation-check i {
            font-size: 12px;
            opacity: 0.7;
        }

        .validation-check.valid i {
            opacity: 1;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .glass-container {
                width: 90%;
                padding: 1.5rem;
                margin: 1rem;
            }

            h2 {
                font-size: 1.75rem;
            }

            .bg-animation {
                animation: slowPan 40s infinite alternate ease-in-out;
            }

            .home-button {
                top: 15px;
                left: 15px;
            }
        }

        @media (max-width: 480px) {
            .glass-container {
                padding: 1.25rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .home-button {
                top: 10px;
                left: 10px;
            }

            .home-button button {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 20;
            display: flex;
            justify-content: center;
            align-items: center;
            display: none;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            border-top-color: #3b82f6;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        /* Success animation */
        @keyframes successPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.8;
            }
        }

        .success-pulse {
            animation: successPulse 2s ease-in-out infinite;
        }

        /* Home button */
        .home-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 10;
        }

        .home-button button {
            transition: all 0.3s ease;
        }

        .home-button button:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Background animation -->
    <div class="bg-animation"></div>

    <!-- Home Button -->
    <div class="home-button">
        <button onclick="window.location.href='index.php'"
            class="glass-button-secondary text-white font-medium py-2 px-4 rounded-xl flex items-center justify-center shadow-lg">
            <i class="fas fa-home mr-2"></i> Home
        </button>
    </div>

    <!-- Floating particles -->
    <div id="particles"></div>

    <!-- Loading overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Main container -->
    <div class="glass-container floating-element w-full max-w-md p-8 relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-500/10 rounded-full blur-xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-indigo-500/10 rounded-full blur-xl"></div>

        <!-- Logo and title -->
        <div class="flex justify-center mb-2">
            <div
                class="w-16 h-16 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-2xl flex items-center justify-center border border-white/10">
                <i class="fas fa-user-plus text-2xl text-white"></i>
            </div>
        </div>

        <h2 class="text-3xl font-bold text-center text-white mb-2 text-glow">Join QuickSean</h2>
        <p class="text-center text-white/70 mb-6">Create your account</p>

        <!-- Error message -->
        <?php if (isset($register_error)): ?>
            <div class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg">
                <p class="text-red-200 text-center text-sm flex items-center justify-center">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $register_error; ?>
                </p>
            </div>
        <?php endif; ?>

        <!-- Success message -->
        <?php if (isset($register_success)): ?>
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-lg success-pulse">
                <p class="text-green-200 text-center text-sm flex items-center justify-center">
                    <i class="fas fa-check-circle mr-2"></i> <?php echo $register_success; ?>
                </p>
                <div class="mt-4 flex justify-center">
                    <a href="index.php"
                        class="glass-success-button text-white font-semibold py-2 px-6 rounded-xl flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-2"></i> Go to Login
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Registration form -->
        <form id="register-form" action="Register.php" method="POST"
            class="space-y-5 <?php echo isset($register_success) ? 'hidden' : ''; ?>">
            <!-- Username field -->
            <div>
                <label for="username" class="block text-sm font-medium text-white/80 mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input type="text" id="username" name="username" placeholder="Choose a username"
                    class="w-full px-4 py-3 glass-input rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/50"
                    required>
                <div class="mt-2 text-xs text-white/60" id="username-hint">
                    <div class="flex items-center mb-1">
                        <span class="validation-check" id="username-length-check"><i class="fas fa-check"></i></span>
                        <span>3-20 characters</span>
                    </div>
                    <div class="flex items-center">
                        <span class="validation-check" id="username-availability-check"><i
                                class="fas fa-check"></i></span>
                        <span>Available (checking...)</span>
                    </div>
                </div>
            </div>

            <!-- Password field -->
            <div>
                <label for="password" class="block text-sm font-medium text-white/80 mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="Create a strong password"
                        class="w-full px-4 py-3 glass-input rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/50 pr-10"
                        required>
                    <button type="button" class="absolute right-3 top-3 text-white/60 hover:text-white"
                        id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mt-2">
                    <div class="password-strength strength-0" id="password-strength"></div>
                    <div class="mt-2 text-xs text-white/60" id="password-hint">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div class="flex items-center">
                                <span class="validation-check" id="length-check"><i class="fas fa-check"></i></span>
                                <span>8+ characters</span>
                            </div>
                            <div class="flex items-center">
                                <span class="validation-check" id="uppercase-check"><i class="fas fa-check"></i></span>
                                <span>Uppercase letter</span>
                            </div>
                            <div class="flex items-center">
                                <span class="validation-check" id="lowercase-check"><i class="fas fa-check"></i></span>
                                <span>Lowercase letter</span>
                            </div>
                            <div class="flex items-center">
                                <span class="validation-check" id="number-check"><i class="fas fa-check"></i></span>
                                <span>Number (0-9)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="validation-check" id="special-check"><i class="fas fa-check"></i></span>
                                <span>Special character</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Confirm Password field -->
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-white/80 mb-2">
                    <i class="fas fa-lock mr-2"></i>Confirm Password
                </label>
                <div class="relative">
                    <input type="password" id="confirm_password" name="confirm_password"
                        placeholder="Re-enter your password"
                        class="w-full px-4 py-3 glass-input rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/50 pr-10"
                        required>
                    <button type="button" class="absolute right-3 top-3 text-white/60 hover:text-white"
                        id="toggleConfirmPassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="mt-2 text-xs text-white/60" id="confirm-hint">
                    <div class="flex items-center">
                        <span class="validation-check" id="match-check"><i class="fas fa-check"></i></span>
                        <span>Passwords match</span>
                    </div>
                </div>
            </div>

            <!-- Terms agreement -->
            <div class="flex items-center">
                <input type="checkbox" id="terms" name="terms"
                    class="h-4 w-4 rounded border-white/30 bg-white/10 focus:ring-blue-500/50" required>
                <label for="terms" class="ml-2 text-sm text-white/70">
                    I agree to the
                    <a href="#" class="text-blue-300 hover:text-blue-200 transition">Terms of Service</a>
                    and
                    <a href="#" class="text-blue-300 hover:text-blue-200 transition">Privacy Policy</a>
                </label>
            </div>

            <!-- Register button -->
            <button type="submit" name="register" id="register-button"
                class="w-full glass-button text-white font-semibold py-3 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-plus mr-2"></i>
                <span id="button-text">Create Account</span>
                <span id="button-spinner" class="hidden ml-2">
                    <i class="fas fa-spinner fa-spin"></i>
                </span>
            </button>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-6">
            <div class="flex-grow h-px bg-white/20"></div>
            <span class="mx-4 text-white/50 text-sm">OR</span>
            <div class="flex-grow h-px bg-white/20"></div>
        </div>

        <!-- Login link -->
        <p class="text-center text-white/70">
            Already have an account?
            <a href="Login.php" class="text-blue-300 hover:text-blue-200 font-medium transition ml-1">
                Login here
            </a>
        </p>

        <!-- Social registration options -->
        <div class="mt-6">
            <p class="text-center text-white/60 text-sm mb-3">Register with</p>
            <div class="flex justify-center space-x-4">
                <button
                    class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
                    <i class="fab fa-google text-white"></i>
                </button>
                <button
                    class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
                    <i class="fab fa-github text-white"></i>
                </button>
                <button
                    class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition">
                    <i class="fab fa-twitter text-white"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = window.innerWidth < 640 ? 15 : 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                // Random properties
                const size = Math.random() * 10 + 5;
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const opacity = Math.random() * 0.3 + 0.1;
                const delay = Math.random() * 5;

                // Apply styles
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${posX}%`;
                particle.style.top = `${posY}%`;
                particle.style.opacity = opacity;
                particle.style.animation = `float ${Math.random() * 10 + 10}s ease-in-out ${delay}s infinite`;

                particlesContainer.appendChild(particle);
            }
        }

        // Toggle password visibility
        function togglePasswordVisibility(inputId, toggleId) {
            const passwordInput = document.getElementById(inputId);
            const toggleButton = document.getElementById(toggleId);

            toggleButton.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' :
                    '<i class="fas fa-eye-slash"></i>';
            });
        }

        // Check password strength
        function checkPasswordStrength(password) {
            let strength = 0;

            // Length check
            if (password.length >= 8) {
                strength++;
                document.getElementById('length-check').classList.add('valid');
            } else {
                document.getElementById('length-check').classList.remove('valid');
            }

            // Uppercase check
            if (/[A-Z]/.test(password)) {
                strength++;
                document.getElementById('uppercase-check').classList.add('valid');
            } else {
                document.getElementById('uppercase-check').classList.remove('valid');
            }

            // Lowercase check
            if (/[a-z]/.test(password)) {
                strength++;
                document.getElementById('lowercase-check').classList.add('valid');
            } else {
                document.getElementById('lowercase-check').classList.remove('valid');
            }

            // Number check
            if (/[0-9]/.test(password)) {
                strength++;
                document.getElementById('number-check').classList.add('valid');
            } else {
                document.getElementById('number-check').classList.remove('valid');
            }

            // Special character check
            if (/[^A-Za-z0-9]/.test(password)) {
                strength++;
                document.getElementById('special-check').classList.add('valid');
            } else {
                document.getElementById('special-check').classList.remove('valid');
            }

            // Update strength indicator
            const strengthBar = document.getElementById('password-strength');
            strengthBar.className = `password-strength strength-${strength}`;

            return strength;
        }

        // Check if passwords match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchCheck = document.getElementById('match-check');

            if (confirmPassword.length > 0 && password === confirmPassword) {
                matchCheck.classList.add('valid');
                return true;
            } else {
                matchCheck.classList.remove('valid');
                return false;
            }
        }

        // Check username requirements
        function checkUsername() {
            const username = document.getElementById('username').value;
            const lengthCheck = document.getElementById('username-length-check');

            if (username.length >= 3 && username.length <= 20) {
                lengthCheck.classList.add('valid');
                return true;
            } else {
                lengthCheck.classList.remove('valid');
                return false;
            }
        }

        // Handle form submission
        document.getElementById('register-form').addEventListener('submit', function(e) {
            const passwordStrength = checkPasswordStrength(document.getElementById('password').value);
            const passwordsMatch = checkPasswordMatch();
            const usernameValid = checkUsername();
            const termsChecked = document.getElementById('terms').checked;

            if (!usernameValid) {
                e.preventDefault();
                alert('Username must be between 3 and 20 characters.');
                return;
            }

            if (passwordStrength < 3) {
                e.preventDefault();
                alert('Please use a stronger password (at least 3 out of 5 requirements).');
                return;
            }

            if (!passwordsMatch) {
                e.preventDefault();
                alert('Passwords do not match.');
                return;
            }

            if (!termsChecked) {
                e.preventDefault();
                alert('Please agree to the Terms of Service and Privacy Policy.');
                return;
            }

            // Show loading state
            document.getElementById('button-text').classList.add('hidden');
            document.getElementById('button-spinner').classList.remove('hidden');
            document.getElementById('register-button').disabled = true;

            // Show loading overlay
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.style.display = 'flex';
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();

            // Setup password toggles
            togglePasswordVisibility('password', 'togglePassword');
            togglePasswordVisibility('confirm_password', 'toggleConfirmPassword');

            // Real-time validation
            document.getElementById('password').addEventListener('input', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
            });

            document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);
            document.getElementById('username').addEventListener('input', checkUsername);

            // Add click effect to glass buttons
            const buttons = document.querySelectorAll('.glass-button, .glass-success-button, .glass-button-secondary');
            buttons.forEach(button => {
                button.addEventListener('mousedown', function() {
                    this.style.transform = 'translateY(0)';
                });

                button.addEventListener('mouseup', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            // Recreate particles on resize for better responsiveness
            document.getElementById('particles').innerHTML = '';
            createParticles();
        });
    </script>
</body>

</html>
<?php
closeConnection(); // Close the database connection
?>