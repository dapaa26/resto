<?php
session_start();
require '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    else {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        }
        else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashed_password', 'user')";

            if ($conn->query($sql)) {
                $success = "Registration successful! You can now login.";
            }
            else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Resto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], serif: ['Playfair Display', 'serif'] },
                    colors: { brand: { 500: '#c88656', 600: '#bb6e46', 900: '#663b2f' } }
                }
            }
        }
    </script>
</head>
<body class="bg-[#0f172a] text-slate-200 font-sans min-h-screen grid grid-cols-1 lg:grid-cols-2">

    <!-- Left Side: Image/Branding -->
    <div class="relative hidden lg:flex flex-col justify-center items-center bg-slate-900 overflow-hidden order-last">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover opacity-40 hover:scale-105 transition-transform duration-[20s]" alt="Cozy Dining">
        </div>
        <div class="relative z-10 text-center p-12">
            <div class="w-20 h-20 bg-brand-500 rounded-full flex items-center justify-center text-4xl text-white font-serif font-bold mb-8 mx-auto shadow-2xl shadow-brand-500/30">
                R
            </div>
            <h1 class="font-serif text-5xl font-bold text-white mb-6">Join the Experience</h1>
            <p class="text-xl text-slate-300 max-w-md mx-auto leading-relaxed">
                Create an account to unlock exclusive offers, priority reservations, and a seamless dining journey.
            </p>
        </div>
    </div>

    <!-- Right Side: Form -->
    <div class="flex items-center justify-center p-8 sm:p-12 lg:p-24 relative order-first">
        <div class="w-full max-w-md">
            <div class="mb-10 text-center lg:text-left">
                <a href="../index.php" class="inline-flex items-center text-sm text-brand-500 hover:text-brand-400 mb-6 transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Home
                </a>
                <h2 class="font-serif text-4xl font-bold text-white mb-2">Create Account</h2>
                <p class="text-slate-400">Begin your culinary journey today.</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-xl mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <?php echo $error; ?>
                </div>
            <?php
endif; ?>

            <?php if ($success): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 p-4 rounded-xl mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <?php echo $success; ?>
                    <a href="login.php" class="ml-2 font-bold underline">Login now</a>
                </div>
            <?php
endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Full Name</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500"><i class="far fa-user"></i></span>
                        <input type="text" name="name" required placeholder="John Doe" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500"><i class="far fa-envelope"></i></span>
                        <input type="email" name="email" required placeholder="john@example.com" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" required placeholder="Create a password" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Confirm Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-slate-500"><i class="fas fa-lock"></i></span>
                        <input type="password" name="confirm_password" required placeholder="Confirm password" 
                               class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand-600 text-white font-bold py-4 rounded-xl hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/50 transform hover:-translate-y-1">
                        Create Account
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-slate-500">Already have an account? 
                    <a href="login.php" class="font-bold text-brand-500 hover:text-brand-400 transition-colors">Sign in</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
