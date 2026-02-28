<?php
$path = './';
include 'includes/header.php';
include 'includes/navbar.php'; /* Session check handled in navbar logic or here */
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='auth/login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<div class="pt-32 pb-20 container mx-auto px-6 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-4xl md:text-5xl font-bold text-white mb-2 animate-fade-in-up">Order History</h1>
        <p class="text-slate-400 mb-12 animate-fade-in-up" style="animation-delay: 0.1s;">Track your past gastronomic journeys.</p>

        <?php
$sql = "SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
?>
            <div class="space-y-8 animate-fade-in-up" style="animation-delay: 0.2s;">
                <?php
    while ($order = $result->fetch_assoc()) {
        $order_id = $order['id'];
        $items_sql = "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id=$order_id";
        $items_result = $conn->query($items_sql);

        // Status Colors
        $status_colors = [
            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
            'processing' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
            'completed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
            'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20'
        ];
        $status_class = $status_colors[$order['status']] ?? 'bg-slate-500/10 text-slate-500';
?>
                    
                    <div class="bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-lg transition-all duration-300 hover:shadow-2xl hover:border-slate-700">
                        <!-- Order Header -->
                        <div class="p-6 md:p-8 border-b border-slate-800 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-800/30">
                            <div>
                                <div class="text-sm text-slate-500 uppercase tracking-wider mb-1">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></div>
                                <div class="text-slate-400 text-sm">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="px-4 py-1.5 rounded-full text-sm font-bold border <?php echo $status_class; ?> capitalize">
                                    <?php echo $order['status']; ?>
                                </span>
                                <span class="text-2xl font-bold text-white">$<?php echo number_format($order['total_price'], 2); ?></span>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="p-6 md:p-8">
                            <h4 class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-4">Items Ordered</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php while ($item = $items_result->fetch_assoc()): ?>
                                    <div class="flex items-center gap-4 p-3 rounded-xl bg-slate-800/50 border border-slate-700/50">
                                        <div class="w-10 h-10 rounded-full bg-brand-900/50 text-brand-400 flex items-center justify-center font-bold text-sm">
                                            x<?php echo $item['quantity']; ?>
                                        </div>
                                        <div>
                                            <div class="text-white font-medium"><?php echo htmlspecialchars($item['name']); ?></div>
                                            <div class="text-slate-500 text-sm">$<?php echo number_format($item['price'], 2); ?> each</div>
                                        </div>
                                    </div>
                                <?php
        endwhile; ?>
                            </div>
                        </div>
                        
                        <!-- Footer actions -->
                        <?php if ($order['status'] == 'completed'): ?>
                        <div class="px-6 py-4 bg-slate-900 border-t border-slate-800 flex justify-end">
                            <button class="text-brand-400 hover:text-white text-sm font-medium transition-colors">
                                <i class="fas fa-redo-alt mr-2"></i> Order Again
                            </button>
                        </div>
                        <?php
        endif; ?>
                    </div>
                <?php
    }?>
            </div>
            <?php
}
else {
?>
            <div class="text-center py-20 bg-slate-900 rounded-3xl border border-slate-800 animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="text-6xl text-slate-700 mb-6"><i class="fas fa-receipt"></i></div>
                <h3 class="text-2xl font-semibold text-white mb-2">No orders yet</h3>
                <p class="text-slate-400 mb-8">You haven't placed any orders yet.</p>
                <a href="menu.php" class="inline-flex items-center px-8 py-3 bg-brand-600 text-white rounded-full font-medium hover:bg-brand-500 transition-all shadow-lg shadow-brand-900/40">
                    Start Ordering
                </a>
            </div>
            <?php
}
?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
