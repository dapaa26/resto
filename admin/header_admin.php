<?php
// admin/includes/sidebar.php (Inline for now to avoid complexity or new files if user prefers)
// Actually better to have a dedicated Admin Header since layout differs significantly
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Resto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: { brand: { 500: '#c88656', 600: '#bb6e46', 900: '#663b2f' }, slate: { 850: '#151e32' } }
                }
            }
        }
    </script>
</head>
<body class="bg-[#0f172a] text-slate-100 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex-shrink-0 flex flex-col transition-all duration-300">
        <div class="h-20 flex items-center px-8 border-b border-slate-800">
            <span class="text-2xl font-bold bg-gradient-to-r from-brand-500 to-amber-500 bg-clip-text text-transparent">Resto Admin</span>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                <i class="fas fa-home"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-6 mb-2 px-4">Menu Management</div>
            
            <a href="products.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                <i class="fas fa-utensils"></i>
                <span class="font-medium">Products</span>
            </a>
            
            <a href="categories.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                <i class="fas fa-list-alt"></i>
                <span class="font-medium">Categories</span>
            </a>
            
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-6 mb-2 px-4">Business</div>
            
            <a href="orders.php" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-brand-600 text-white shadow-lg shadow-brand-900/40' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span class="font-medium">Orders</span>
            </a>

            <!-- Divider -->
            <div class="my-6 border-t border-slate-800"></div>

            <a href="../index.php" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-400 hover:bg-emerald-500/10 transition-colors">
                <i class="fas fa-external-link-alt"></i>
                <span class="font-medium">View Website</span>
            </a>
            
            <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition-colors">
                <i class="fas fa-sign-out-alt"></i>
                <span class="font-medium">Logout</span>
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-white font-bold border border-slate-700">
                    <?php echo substr($username, 0, 1); ?>
                </div>
                <div>
                    <div class="text-sm font-medium text-white"><?php echo $username; ?></div>
                    <div class="text-xs text-slate-500">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-900 p-8">
