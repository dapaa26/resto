<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include 'header_admin.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-white mb-2">Orders</h1>
    <p class="text-slate-400">View and manage customer orders.</p>
</div>

<div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Order ID</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Customer</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Date</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Total</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Status</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700 text-slate-300">
                <?php
$sql = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status_colors = [
            'pending' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
            'processing' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
            'completed' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
            'cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20'
        ];
        $status_class = $status_colors[$row['status']] ?? 'bg-slate-500/10 text-slate-500 border-slate-500/20';

        echo "<tr class='hover:bg-slate-700/50 transition-colors'>
                            <td class='px-6 py-4 font-mono text-slate-500'>#" . str_pad($row['id'], 5, '0', STR_PAD_LEFT) . "</td>
                            <td class='px-6 py-4 font-medium text-white'>{$row['user_name']}</td>
                            <td class='px-6 py-4 text-slate-400'>" . date('M j, Y H:i', strtotime($row['created_at'])) . "</td>
                            <td class='px-6 py-4 font-bold text-white'>\${$row['total_price']}</td>
                            <td class='px-6 py-4'><span class='px-3 py-1 rounded-full text-xs font-bold {$status_class} border uppercase'>{$row['status']}</span></td>
                            <td class='px-6 py-4 text-right'>
                                <a href='order_details.php?id={$row['id']}' class='inline-block px-4 py-2 rounded-lg bg-slate-700 text-white text-sm hover:bg-brand-600 transition-colors shadow-md'>
                                    View Details
                                </a>
                            </td>
                        </tr>";
    }
}
else {
    echo "<tr><td colspan='6' class='px-6 py-8 text-center text-slate-500'>No orders found.</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</div>

</main></body></html>
