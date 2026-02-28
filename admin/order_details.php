<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = intval($_GET['id']);

// Update Status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $status = $conn->real_escape_string($_POST['status']);
    $update_sql = "UPDATE orders SET status='$status' WHERE id=$id";
    if ($conn->query($update_sql)) {
        header("Location: order_details.php?id=$id&updated=1");
        exit;
    }
    else {
        $error = "Error updating order: " . $conn->error;
    }
}

$order_query = $conn->query("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id=$id");
if ($order_query->num_rows == 0) {
    echo "Order not found.";
    exit;
}
$order = $order_query->fetch_assoc();
$items = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id=$id");

include 'header_admin.php';
?>

<div class="mb-8 flex items-center gap-4">
    <a href="orders.php" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-slate-700 hover:text-white transition-colors">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-3xl font-bold text-white mb-1">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h1>
        <p class="text-slate-400 text-sm"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
    </div>
</div>

<?php if (isset($_GET['updated'])): ?>
    <div class="bg-emerald-500/10 text-emerald-500 p-4 rounded-xl border border-emerald-500/20 mb-6 flex items-center gap-3">
        <i class="fas fa-check-circle"></i> Order status updated successfully.
    </div>
<?php
endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Items -->
    <div class="lg:col-span-2">
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl mb-6">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-bold text-white">Order Items</h3>
            </div>
            <div class="p-6 space-y-4">
                <?php while ($item = $items->fetch_assoc()): ?>
                    <div class="flex justify-between items-center bg-slate-900/50 p-4 rounded-xl border border-slate-700/50">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center font-bold text-brand-500 border border-slate-700">
                                x<?php echo $item['quantity']; ?>
                            </div>
                            <div>
                                <h4 class="font-medium text-white"><?php echo $item['name']; ?></h4>
                                <span class="text-slate-500 text-sm">$<?php echo $item['price']; ?> per unit</span>
                            </div>
                        </div>
                        <span class="font-bold text-white">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                    </div>
                <?php
endwhile; ?>
                
                <div class="border-t border-slate-700 pt-6 mt-6 flex justify-between items-center text-lg">
                    <span class="text-slate-400">Total Amount</span>
                    <span class="font-bold text-brand-500 text-2xl">$<?php echo number_format($order['total_price'], 2); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer & Status -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Customer Details</h3>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-slate-400 mt-1">
                        <i class="far fa-user"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Name</p>
                        <p class="text-white font-medium"><?php echo $order['name']; ?></p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-slate-400 mt-1">
                        <i class="far fa-envelope"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Email</p>
                        <p class="text-white font-medium break-all"><?php echo $order['email']; ?></p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-slate-400 mt-1">
                        <i class="far fa-credit-card"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider">Payment Method</p>
                        <p class="text-white font-medium capitalize"><?php echo $order['payment_method']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Update -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-4">Update Status</h3>
            <form method="POST" action="order_details.php?id=<?php echo $id; ?>">
                <select name="status" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white mb-4 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all">
                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3 rounded-xl shadow-lg shadow-brand-900/40 transition-all transform hover:-translate-y-1">
                    Update Order
                </button>
            </form>
        </div>
    </div>
</div>

</main></body></html>
