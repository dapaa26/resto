<?php
if (!isset($_SESSION['cart']))
    $_SESSION['cart'] = [];
?>
<nav id="navbar" class="fixed w-full z-50 transition-all duration-300 top-0 left-0 border-b border-transparent">
    <div class="container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="<?php echo $path; ?>index.php" class="font-serif text-2xl font-bold text-white tracking-wider flex items-center gap-2 group">
                <span class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center text-white text-sm shadow-lg shadow-brand-500/30 transform group-hover:rotate-12 transition-transform duration-300">R</span>
                <span class="group-hover:text-brand-400 transition-colors">Resto<span class="text-brand-500">.</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="<?php echo $path; ?>index.php" class="text-sm font-medium text-slate-300 hover:text-white transition-colors relative group py-2">
                    Home
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo $path; ?>menu.php" class="text-sm font-medium text-slate-300 hover:text-white transition-colors relative group py-2">
                    Menu
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo $path; ?>tables.php" class="text-sm font-medium text-slate-300 hover:text-white transition-colors relative group py-2">
                    Book Table
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo $path; ?>cart.php" class="relative group p-2">
                        <div class="text-slate-300 hover:text-brand-400 transition-colors text-lg">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <?php if (count($_SESSION['cart']) > 0): ?>
                        <span class="absolute top-0 right-0 w-4 h-4 bg-brand-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center border border-slate-900">
                            <?php echo array_sum($_SESSION['cart']); ?>
                        </span>
                        <?php
    endif; ?>
                    </a>
                    
                    <div class="relative group z-50">
                        <button class="flex items-center space-x-2 text-sm font-medium text-slate-300 hover:text-white transition-colors focus:outline-none">
                            <span><?php echo isset($_SESSION['username']) ? explode(' ', $_SESSION['username'])[0] : 'User'; ?></span>
                            <i class="fas fa-chevron-down text-xs transition-transform group-hover:rotate-180"></i>
                        </button>
                        
                        <!-- Dropdown -->
                        <div class="absolute right-0 mt-4 w-48 bg-slate-900/95 backdrop-blur-xl border border-slate-700/50 rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 overflow-hidden z-50">
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="<?php echo $path; ?>admin/dashboard.php" class="block px-4 py-3 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors border-b border-slate-800/50">
                                    <i class="fas fa-columns w-5 mr-1 text-brand-500"></i> Dashboard
                                </a>
                            <?php
    else: ?>
                                <a href="<?php echo $path; ?>orders.php" class="block px-4 py-3 text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors border-b border-slate-800/50">
                                    <i class="fas fa-history w-5 mr-1 text-brand-500"></i> My Orders
                                </a>
                            <?php
    endif; ?>
                            <a href="<?php echo $path; ?>auth/logout.php" class="block px-4 py-3 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                                <i class="fas fa-sign-out-alt w-5 mr-1"></i> Logout
                            </a>
                        </div>
                    </div>
                <?php
else: ?>
                    <div class="flex items-center space-x-4">
                        <a href="<?php echo $path; ?>auth/login.php" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Login</a>
                        <a href="<?php echo $path; ?>auth/register.php" class="px-5 py-2.5 rounded-full bg-brand-600 text-white text-sm font-medium hover:bg-brand-500 transition-all duration-300 shadow-lg shadow-brand-900/20 hover:shadow-brand-500/40 transform hover:-translate-y-0.5">
                            Register
                        </a>
                    </div>
                <?php
endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('translate-x-full')">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 bg-slate-900/95 backdrop-blur-xl z-[60] transform translate-x-full transition-transform duration-300 flex flex-col justify-center items-center space-y-8 md:hidden">
        <button onclick="document.getElementById('mobile-menu').classList.toggle('translate-x-full')" class="absolute top-6 right-6 text-slate-400 hover:text-white text-3xl">
            <i class="fas fa-times"></i>
        </button>
        
        <a href="<?php echo $path; ?>index.php" class="text-3xl font-serif font-medium text-white hover:text-brand-500 transition-colors">Home</a>
        <a href="<?php echo $path; ?>menu.php" class="text-3xl font-serif font-medium text-white hover:text-brand-500 transition-colors">Menu</a>
        <a href="<?php echo $path; ?>tables.php" class="text-3xl font-serif font-medium text-white hover:text-brand-500 transition-colors">Book Table</a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo $path; ?>cart.php" class="text-2xl font-serif font-medium text-white hover:text-brand-500 transition-colors">Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            <a href="<?php echo $path; ?>orders.php" class="text-2xl font-serif font-medium text-white hover:text-brand-500 transition-colors">My Orders</a>
            <a href="<?php echo $path; ?>auth/logout.php" class="text-xl font-medium text-red-400 mt-4">Logout</a>
        <?php
else: ?>
            <div class="flex flex-col space-y-4 items-center mt-8">
                <a href="<?php echo $path; ?>auth/login.php" class="text-xl font-medium text-white">Login</a>
                <a href="<?php echo $path; ?>auth/register.php" class="px-8 py-3 rounded-full bg-brand-600 text-white font-medium shadow-lg shadow-brand-500/30">Get Started</a>
            </div>
        <?php
endif; ?>
    </div>
</nav>

<script>
    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
            navbar.classList.add('bg-slate-900/80', 'backdrop-blur-md', 'border-slate-800', 'shadow-lg');
            navbar.classList.remove('border-transparent');
        } else {
            navbar.classList.remove('bg-slate-900/80', 'backdrop-blur-md', 'border-slate-800', 'shadow-lg');
            navbar.classList.add('border-transparent');
        }
    });
</script>
