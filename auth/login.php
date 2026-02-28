<?php
session_start();
require '../config/db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    }
    else {
        header("Location: ../index.php");
    }
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['name'];

            if ($user['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            }
            else {
                header("Location: ../index.php");
            }
            exit;
        }
        else {
            $error = "Invalid password.";
        }
    }
    else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Resto</title>
    <!-- Tailwind & Fonts from Header (Inline for Auth pages to be standalone or reuse header) -->
    <!-- Reusing the same head content for consistency but simplified -->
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
<body class="bg-[#0f172a] text-slate-200 font-sans min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="../assets/img/login-bg.jpg" class="w-full h-full object-cover" alt="Fine Dining Background">
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-[2px]"></div>
    </div>

    <!-- Centered Form Container (Glassmorphism) -->
    <div class="relative z-10 w-full max-w-md p-8 md:p-10 bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl mx-4">
        
        <div class="mb-8 text-center">
            <a href="../index.php" class="inline-flex items-center text-sm text-brand-500 hover:text-brand-400 mb-6 transition-colors font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Back to Home
            </a>
            <div class="w-16 h-16 bg-brand-500 rounded-full flex items-center justify-center text-3xl text-white font-serif font-bold mb-4 mx-auto shadow-lg shadow-brand-500/30">
                R
            </div>
            <h2 class="font-serif text-3xl font-bold text-white mb-2">Welcome Back</h2>
            <p class="text-slate-400">Please enter your details to sign in.</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-xl mb-6 flex items-center animate-pulse">
                <i class="fas fa-exclamation-circle mr-3"></i>
                <?php echo $error; ?>
            </div>
        <?php
endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-slate-500"><i class="far fa-envelope"></i></span>
                    <input type="email" name="email" required placeholder="Enter your email" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-slate-500"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full bg-slate-800/50 border border-slate-700 rounded-xl py-3 pl-11 pr-4 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 rounded border-slate-700 text-brand-500 focus:ring-brand-500 bg-slate-800">
                    <span class="ml-2 text-sm text-slate-400 hover:text-slate-300 transition-colors">Remember me</span>
                </label>
                <a href="#" class="text-sm font-medium text-brand-500 hover:text-brand-400 transition-colors">Forgot password?</a>
            </div>

            <button type="submit" class="w-full bg-brand-600 text-white font-bold py-3.5 rounded-xl hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/50 transform hover:-translate-y-0.5 active:translate-y-0">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center border-t border-slate-700/50 pt-6">
            <p class="text-slate-500">Don't have an account? 
                <a href="register.php" class="font-bold text-brand-500 hover:text-brand-400 transition-colors ml-1">Sign up for free</a>
            </p>
        </div>
    </div>

</body>
</html>
