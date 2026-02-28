<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// Calculate total
$total_price = 0;
$cart_items = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    if ($p) {
        $subtotal = $p['price'] * $qty;
        $total_price += $subtotal;
        $cart_items[] = [
            'name' => $p['name'],
            'qty' => $qty,
            'price' => $p['price'],
            'subtotal' => $subtotal,
            'product_id' => $id
        ];
    }
}
$tax = $total_price * 0.1;
$grand_total = $total_price + $tax;

// Place Order Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment = $_POST['payment_method'];
    $sql = "INSERT INTO orders (user_id, total_price, status, payment_method) VALUES ('$user_id', '$grand_total', 'pending', '$payment')";
    if ($conn->query($sql)) {
        $order_id = $conn->insert_id;
        foreach ($cart_items as $item) {
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '{$item['product_id']}', '{$item['qty']}', '{$item['price']}')");
        }
        unset($_SESSION['cart']);
        header("Location: orders.php?success=1");
        exit;
    }
}

$path = './';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="pt-32 pb-20 container mx-auto px-6 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-white mb-8 text-center animate-fade-in-up">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 animate-fade-in-up" style="animation-delay: 0.2s;">
            <!-- Shipping/Payment Form -->
            <div>
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-8 shadow-xl">
                    <h3 class="font-serif text-2xl font-semibold text-white mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-brand-600 text-white text-sm flex items-center justify-center font-sans">1</span>
                        Shipping Information
                    </h3>
                    
                    <form id="checkoutForm" method="POST" class="space-y-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-slate-400 mb-2">Full Name</label>
                                <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" readonly 
                                       class="w-full bg-slate-800 border border-slate-700 text-slate-300 rounded-xl px-4 py-3 focus:outline-none cursor-not-allowed">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-slate-400 mb-2">Email Address</label>
                                <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly 
                                       class="w-full bg-slate-800 border border-slate-700 text-slate-300 rounded-xl px-4 py-3 focus:outline-none cursor-not-allowed">
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-800">
                            <h3 class="font-serif text-2xl font-semibold text-white mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-brand-600 text-white text-sm flex items-center justify-center font-sans">2</span>
                                Payment Method
                            </h3>
                            
                            <div class="space-y-4">
                                <label class="relative flex items-center p-4 border border-slate-700 rounded-xl cursor-pointer hover:bg-slate-800 transition-colors group">
                                    <input type="radio" name="payment_method" value="card" checked class="w-4 h-4 text-brand-600 focus:ring-brand-500 bg-slate-900 border-slate-600">
                                    <span class="ml-3 flex items-center gap-3 text-slate-300 group-hover:text-white">
                                        <i class="far fa-credit-card text-xl"></i>
                                        Credit Card
                                    </span>
                                </label>
                                
                                <label class="relative flex items-center p-4 border border-slate-700 rounded-xl cursor-pointer hover:bg-slate-800 transition-colors group">
                                    <input type="radio" name="payment_method" value="cash" class="w-4 h-4 text-brand-600 focus:ring-brand-500 bg-slate-900 border-slate-600">
                                    <span class="ml-3 flex items-center gap-3 text-slate-300 group-hover:text-white">
                                        <i class="fas fa-money-bill-wave text-xl"></i>
                                        Cash on Delivery
                                    </span>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-8 shadow-xl sticky top-32">
                    <h3 class="font-serif text-2xl font-semibold text-white mb-6">Order Summary</h3>
                    
                    <div class="space-y-4 mb-6 max-h-80 overflow-y-auto custom-scrollbar pr-2">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="flex justify-between items-center py-2">
                                <div class="flex items-center gap-3">
                                    <span class="text-brand-500 font-bold text-sm bg-brand-900/30 px-2 py-1 rounded">x<?php echo $item['qty']; ?></span>
                                    <span class="text-slate-300"><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                                <span class="text-slate-400">$<?php echo number_format($item['subtotal'], 2); ?></span>
                            </div>
                        <?php
endforeach; ?>
                    </div>
                    
                    <div class="border-t border-slate-800 pt-6 space-y-3">
                        <div class="flex justify-between text-slate-400">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($total_price, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Tax (10%)</span>
                            <span>$<?php echo number_format($tax, 2); ?></span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="text-lg font-semibold text-white">Total</span>
                            <span class="text-3xl font-bold text-brand-500">$<?php echo number_format($grand_total, 2); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" form="checkoutForm" class="w-full mt-8 bg-brand-600 text-white font-bold py-4 rounded-xl hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/50 transform hover:-translate-y-1 block text-center">
                        Complete Order
                    </button>
                    
                    <p class="text-center text-slate-500 text-sm mt-4">
                        <i class="fas fa-lock mr-1"></i> Secure Encrypted Transaction
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
