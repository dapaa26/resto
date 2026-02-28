<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit;
}

include 'header_admin.php';
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Products</h1>
        <p class="text-slate-400">Manage your menu items.</p>
    </div>
    <a href="product_form.php" class="bg-brand-600 hover:bg-brand-500 text-white px-6 py-3 rounded-xl font-medium shadow-lg shadow-brand-900/40 transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Image</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Name</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Category</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Price</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700">Status</th>
                    <th class="px-6 py-4 font-semibold border-b border-slate-700 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700 text-slate-300">
                <?php
$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status = $row['is_available']
            ? '<span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">Available</span>'
            : '<span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-500/10 text-slate-500 border border-slate-500/20">Unavailable</span>';

        echo "<tr class='hover:bg-slate-700/50 transition-colors group'>
                            <td class='px-6 py-4'>
                                <img src='../assets/img/{$row['image']}' class='w-12 h-12 rounded-lg object-cover border border-slate-600'>
                            </td>
                            <td class='px-6 py-4 font-medium text-white'>{$row['name']}</td>
                            <td class='px-6 py-4'>{$row['category_name']}</td>
                            <td class='px-6 py-4'>\${$row['price']}</td>
                            <td class='px-6 py-4'>{$status}</td>
                            <td class='px-6 py-4 text-right'>
                                <div class='flex justify-end gap-2'>
                                    <a href='product_form.php?id={$row['id']}' class='w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 hover:bg-blue-500 hover:text-white flex items-center justify-center transition-all'>
                                        <i class='fas fa-edit'></i>
                                    </a>
                                    <a href='products.php?delete={$row['id']}' onclick='return confirm(\"Are you sure?\")' class='w-8 h-8 rounded-lg bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </div>
                            </td>
                        </tr>";
    }
}
else {
    echo "<tr><td colspan='6' class='px-6 py-8 text-center text-slate-500'>No products found. Start by adding one!</td></tr>";
}
?>
            </tbody>
        </table>
    </div>
</div>

</main></body></html>
