<?php
session_start();
require 'config/db.php';

// Cart Logic (Keep existing logic)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $qty = isset($_POST['quantity']) ? $_POST['quantity'] : 1;
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    }
    else {
        $_SESSION['cart'][$id] = $qty;
    }
    header("Location: cart.php");
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty == 0) {
            unset($_SESSION['cart'][$id]);
        }
        else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

$path = './';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="pt-32 pb-20 container mx-auto px-6 min-h-screen">
    <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mb-2 animate-fade-in-up">Your Cart</h1>
    <p class="text-slate-400 mb-12 animate-fade-in-up" style="animation-delay: 0.1s;">Review your selection before checkout.</p>
    
    <?php if (empty($_SESSION['cart'])): ?>
        <div class="text-center py-20 bg-slate-900 rounded-3xl border border-slate-800 animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="text-6xl text-slate-700 mb-6"><i class="fas fa-shopping-basket"></i></div>
            <h3 class="text-2xl font-semibold text-white mb-2">Your cart is empty</h3>
            <p class="text-slate-400 mb-8">Looks like you haven't added anything yet.</p>
            <a href="menu.php" class="inline-flex items-center px-8 py-3 bg-brand-600 text-white rounded-full font-medium hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/40">
                Browse Menu
            </a>
        </div>
    <?php
else: ?>
        <form method="POST" action="" class="grid grid-cols-1 lg:grid-cols-3 gap-12 animate-fade-in-up" style="animation-delay: 0.3s;">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-6 md:p-8 shadow-xl">
                    <div class="hidden md:grid grid-cols-12 gap-4 text-sm font-medium text-slate-500 uppercase tracking-wider mb-6 pb-4 border-b border-slate-800">
                        <div class="col-span-6">Product</div>
                        <div class="col-span-2 text-center">Qty</div>
                        <div class="col-span-2 text-right">Price</div>
                        <div class="col-span-2 text-right">Total</div>
                    </div>

                    <?php
    $total = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $result = $conn->query("SELECT * FROM products WHERE id=$id");
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
?>
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center border-b border-slate-800 pb-6 mb-6 last:border-0 last:pb-0 last:mb-0 relative group">
                                <!-- Product Info -->
                                <div class="col-span-6 flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-slate-800">
                                        <img src="assets/img/<?php echo $product['image']; ?>" class="w-full h-full object-cover" alt="<?php echo $product['name']; ?>">
                                    </div>
                                    <div>
                                        <h4 class="font-serif text-lg font-semibold text-white mb-1"><?php echo $product['name']; ?></h4>
                                        <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="text-sm text-red-400 hover:text-red-300 transition-colors flex items-center gap-1">
                                            <i class="fas fa-trash-alt"></i> Remove
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Qty -->
                                <div class="col-span-2 flex justify-center">
                                    <input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $qty; ?>" min="1" 
                                           class="w-16 bg-slate-800 border border-slate-700 text-white text-center rounded-lg py-1 focus:ring-1 focus:ring-brand-500 focus:outline-none">
                                </div>
                                
                                <!-- Price -->
                                <div class="col-span-2 text-right text-slate-400">
                                    $<?php echo $product['price']; ?>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="col-span-2 text-right font-semibold text-brand-500">
                                    $<?php echo number_format($subtotal, 2); ?>
                                </div>
                            </div>
                            <?php
        }
    }
?>
                </div>

                <div class="flex justify-between items-center">
                    <a href="menu.php" class="text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                    <button type="submit" name="update_cart" class="text-brand-400 hover:text-brand-300 font-medium transition-colors">
                        Update Cart
                    </button>
                </div>
            </div>
            
            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-8 shadow-xl sticky top-32">
                    <h3 class="font-serif text-2xl font-bold text-white mb-6">Order Summary</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-slate-400">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Tax (10%)</span>
                            <span>$<?php echo number_format($total * 0.1, 2); ?></span>
                        </div>
                        <div class="border-t border-slate-800 pt-4 flex justify-between items-center">
                            <span class="text-lg font-semibold text-white">Total</span>
                            <span class="text-2xl font-bold text-brand-500">$<?php echo number_format($total * 1.1, 2); ?></span>
                        </div>
                    </div>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="w-full block text-center bg-brand-600 text-white font-bold py-4 rounded-xl hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/50 transform hover:-translate-y-1">
                            Proceed to Checkout
                        </a>
                    <?php
    else: ?>
                        <a href="auth/login.php" class="w-full block text-center bg-slate-800 text-white font-bold py-4 rounded-xl hover:bg-slate-700 transition-all border border-slate-700">
                            Login to Checkout
                        </a>
                    <?php
    endif; ?>
                    
                    <div class="mt-6 flex items-center justify-center gap-4 text-slate-500 text-sm">
                        <i class="fab fa-cc-visa text-2xl"></i>
                        <i class="fab fa-cc-mastercard text-2xl"></i>
                        <i class="fab fa-cc-amex text-2xl"></i>
                    </div>
                </div>
            </div>
        </form>
    <?php
endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
