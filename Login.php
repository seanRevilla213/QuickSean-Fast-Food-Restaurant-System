<?php
session_start();
require_once 'db_connection.php'; // Adjust path if needed

// Handle login
if (isset($_POST['login'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $login_error = "All fields are required.";
    } else {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $login_error = "Invalid username or password.";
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
    <title>Login - QuickSean</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 25%, #1c3f6e 50%, #0f2b4d 100%);
            overflow-x: hidden;
        }

        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('Landscapebg.png') no-repeat center center / cover;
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

        .skeleton {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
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
        }

        @media (max-width: 480px) {
            .glass-container {
                padding: 1.25rem;
            }

            h2 {
                font-size: 1.5rem;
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

        .home-button {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 10;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Background animation -->
    <div class="bg-animation"></div>

    <!-- Home Button -->
    <div class="home-button">
        <button onclick="window.location.href='index.php'"
            class="glass-button-secondary text-white font-medium py-2 px-4 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-105">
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

        <!-- Skeleton Loader (hidden by default) -->
        <div class="skeleton-container hidden">
            <div class="space-y-6">
                <!-- Title skeleton -->
                <div class="skeleton h-10 w-48 mx-auto rounded-lg"></div>

                <!-- Error skeleton -->
                <div class="skeleton h-6 w-full rounded"></div>

                <!-- Form skeletons -->
                <div class="space-y-5">
                    <div>
                        <div class="skeleton h-4 w-24 mb-2 rounded"></div>
                        <div class="skeleton h-12 w-full rounded-lg"></div>
                    </div>
                    <div>
                        <div class="skeleton h-4 w-24 mb-2 rounded"></div>
                        <div class="skeleton h-12 w-full rounded-lg"></div>
                    </div>
                    <div class="skeleton h-12 w-full rounded-lg"></div>
                </div>

                <!-- Link skeleton -->
                <div class="skeleton h-5 w-40 mx-auto rounded"></div>
            </div>
        </div>

        <!-- Login Form -->
        <div id="login-form">
            <!-- Logo and title -->
            <div class="flex justify-center mb-2">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-2xl flex items-center justify-center border border-white/10">
                    <i class="fas fa-bolt text-2xl text-white"></i>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-center text-white mb-2 text-glow">QuickSean</h2>
            <p class="text-center text-white/70 mb-6">Sign in to your account</p>

            <!-- Error message -->
            <?php if (isset($login_error)): ?>
                <div class="mb-6 p-3 bg-red-500/20 border border-red-500/30 rounded-lg">
                    <p class="text-red-200 text-center text-sm flex items-center justify-center">
                        <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $login_error; ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Login form -->
            <form id="loginForm" action="index.php" method="POST" class="space-y-5">
                <!-- Username field -->
                <div>
                    <label for="login-username" class="block text-sm font-medium text-white/80 mb-2">
                        <i class="fas fa-user mr-2"></i>Username
                    </label>
                    <input type="text" id="login-username" name="username" placeholder="Enter your username"
                        class="w-full px-4 py-3 glass-input rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                </div>

                <!-- Password field -->
                <div>
                    <label for="login-password" class="block text-sm font-medium text-white/80 mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="login-password" name="password" placeholder="Enter your password"
                        class="w-full px-4 py-3 glass-input rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                </div>

                <!-- Remember me & Forgot password -->
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember"
                            class="h-4 w-4 rounded border-white/30 bg-white/10 focus:ring-blue-500/50">
                        <label for="remember" class="ml-2 text-sm text-white/70">Remember me</label>
                    </div>
                    <a href="#" class="text-sm text-blue-300 hover:text-blue-200 transition">Forgot password?</a>
                </div>

                <!-- Login button -->
                <button type="submit" name="login"
                    class="w-full glass-button text-white font-semibold py-3 rounded-xl flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center my-6">
                <div class="flex-grow h-px bg-white/20"></div>
                <span class="mx-4 text-white/50 text-sm">OR</span>
                <div class="flex-grow h-px bg-white/20"></div>
            </div>

            <!-- Register link -->
            <p class="text-center text-white/70">
                Don't have an account?
                <button type="button" onclick="window.location.href='register.php'"
                    class="text-blue-300 hover:text-blue-200 font-medium transition ml-1">
                    Register here
                </button>
            </p>

            <!-- Social login options -->
            <div class="mt-6">
                <p class="text-center text-white/60 text-sm mb-3">Sign in with</p>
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

        // Handle form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            // Show loading overlay
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.style.display = 'flex';

            // Show skeleton and hide form
            document.querySelector('.skeleton-container').classList.remove('hidden');
            document.getElementById('login-form').style.opacity = '0.3';

            // Simulate loading for demo purposes
            setTimeout(() => {
                // In real scenario, the form would submit naturally
                // This is just for demo of the loading effect
                console.log('Form submitted');
            }, 1500);
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();

            // Add input focus effects
            const inputs = document.querySelectorAll('.glass-input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('opacity-100');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('opacity-100');
                });
            });

            // Add click effect to glass buttons
            const buttons = document.querySelectorAll('.glass-button, .glass-button-secondary');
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