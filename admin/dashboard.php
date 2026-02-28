<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Stats
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='pending'")->fetch_assoc()['count'];

include 'header_admin.php'; // Use the new Tailwind Admin Header
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Dashboard Overview</h1>
        <p class="text-slate-400">Welcome back, here's what's happening at Resto today.</p>
    </div>
    <div class="text-sm text-slate-400 bg-slate-800 px-4 py-2 rounded-lg border border-slate-700">
        <?php echo date('l, F j, Y'); ?>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-utensils text-6xl text-brand-500"></i>
        </div>
        <p class="text-slate-400 text-sm font-medium uppercase tracking-wider mb-2">Total Products</p>
        <h3 class="text-3xl font-bold text-white"><?php echo $total_products; ?></h3>
    </div>

    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-shopping-bag text-6xl text-blue-500"></i>
        </div>
        <p class="text-slate-400 text-sm font-medium uppercase tracking-wider mb-2">Total Orders</p>
        <h3 class="text-3xl font-bold text-white"><?php echo $total_orders; ?></h3>
    </div>
    
    <div class="bg-brand-600 p-6 rounded-2xl shadow-lg shadow-brand-900/40 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-20 group-hover:opacity-30 transition-opacity">
            <i class="fas fa-clock text-6xl text-white"></i>
        </div>
        <p class="text-brand-100 text-sm font-medium uppercase tracking-wider mb-2">Pending Orders</p>
        <h3 class="text-3xl font-bold text-white"><?php echo $pending_orders; ?></h3>
        <a href="orders.php" class="absolute bottom-4 right-4 text-xs bg-white/20 hover:bg-white/30 px-2 py-1 rounded transition-colors text-white">View All</a>
    </div>

    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <i class="fas fa-users text-6xl text-emerald-500"></i>
        </div>
        <p class="text-slate-400 text-sm font-medium uppercase tracking-wider mb-2">Total Users</p>
        <h3 class="text-3xl font-bold text-white"><?php echo $total_users; ?></h3>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
    <div class="p-6 border-b border-slate-700 flex justify-between items-center">
        <h3 class="text-lg font-bold text-white">Recent Orders</h3>
        <a href="orders.php" class="text-brand-500 hover:text-brand-400 text-sm font-medium">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Order ID</th>
                    <th class="px-6 py-4 font-semibold">User</th>
                    <th class="px-6 py-4 font-semibold">Total</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700 text-slate-300">
                <?php
$recent = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
if ($recent->num_rows > 0) {
    while ($row = $recent->fetch_assoc()) {
        $status_colors = [
            'pending' => 'bg-amber-500/10 text-amber-500',
            'processing' => 'bg-blue-500/10 text-blue-500',
            'completed' => 'bg-emerald-500/10 text-emerald-500',
            'cancelled' => 'bg-red-500/10 text-red-500'
        ];
        $status_class = $status_colors[$row['status']] ?? 'bg-slate-500/10 text-slate-500';

        echo "<tr class='hover:bg-slate-700/50 transition-colors'>
                            <td class='px-6 py-4'>#" . str_pad($row['id'], 5, '0', STR_PAD_LEFT) . "</td>
                            <td class='px-6 py-4 font-medium text-white'>{$row['user_name']}</td>
                            <td class='px-6 py-4'>\${$row['total_price']}</td>
                            <td class='px-6 py-4'><span class='px-3 py-1 rounded-full text-xs font-bold {$status_class} uppercase'>{$row['status']}</span></td>
                            <td class='px-6 py-4 text-right'>
                                <a href='order_details.php?id={$row['id']}' class='text-slate-400 hover:text-white transition-colors'><i class='fas fa-eye'></i></a>
                            </td>
                        </tr>";
    }
}
else {
    echo "<tr><td colspan='5' class='px-6 py-8 text-center text-slate-500'>No orders found.</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</div>

</main></body></html>
