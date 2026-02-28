<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    header("Location: categories.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Check if products exist
    $check = $conn->query("SELECT * FROM products WHERE category_id=$id");
    if ($check->num_rows > 0) {
        $error = "Cannot delete category with associated products.";
    }
    else {
        $conn->query("DELETE FROM categories WHERE id=$id");
        header("Location: categories.php");
        exit;
    }
}

include 'header_admin.php';
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-white mb-2">Categories</h1>
        <p class="text-slate-400">Organize your menu.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add Form -->
    <div>
        <div class="bg-slate-800 rounded-2xl border border-slate-700 p-6 shadow-xl sticky top-8">
            <h3 class="text-xl font-bold text-white mb-6">Add New Category</h3>
            <?php if (isset($error)): ?>
                <div class="bg-red-500/10 text-red-500 p-3 rounded-lg text-sm mb-4 border border-red-500/20">
                    <?php echo $error; ?>
                </div>
            <?php
endif; ?>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Name</label>
                    <input type="text" name="name" required placeholder="e.g. Appetizers"
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                </div>
                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-medium py-3 rounded-xl shadow-lg shadow-brand-900/40 transition-all transform hover:-translate-y-1">
                    Add Category
                </button>
            </form>
        </div>
    </div>

    <!-- List -->
    <div class="lg:col-span-2">
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
            <table class="w-full text-left">
                <thead class="bg-slate-900/50 text-slate-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold border-b border-slate-700">ID</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-700">Name</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-700 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700 text-slate-300">
                    <?php
$result = $conn->query("SELECT * FROM categories");
while ($row = $result->fetch_assoc()) {
    echo "<tr class='hover:bg-slate-700/50 transition-colors'>
                            <td class='px-6 py-4 text-slate-500'>#{$row['id']}</td>
                            <td class='px-6 py-4 font-medium text-white'>{$row['name']}</td>
                            <td class='px-6 py-4 text-right'>
                                <a href='categories.php?delete={$row['id']}' onclick='return confirm(\"Are you sure?\")' class='text-red-400 hover:text-white transition-colors p-2 rounded-lg hover:bg-red-500/10'>
                                    <i class='fas fa-trash'></i>
                                </a>
                            </td>
                        </tr>";
}
?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</main></body></html>
