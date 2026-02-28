<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$product = null;
if ($id) {
    $product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $image = $product ? $product['image'] : 'default.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/img/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = basename($_FILES["image"]["name"]);
    }

    if ($id) {
        $sql = "UPDATE products SET name='$name', description='$description', price='$price', category_id='$category_id', image='$image', is_available='$is_available' WHERE id=$id";
    }
    else {
        $sql = "INSERT INTO products (name, description, price, category_id, image, is_available) VALUES ('$name', '$description', '$price', '$category_id', '$image', '$is_available')";
    }

    if ($conn->query($sql)) {
        header("Location: products.php");
        exit;
    }
    else {
        $error = "Error: " . $conn->error;
    }
}

include 'header_admin.php';
?>

<div class="max-w-3xl mx-auto">
    <div class="mb-8 flex items-center gap-4">
        <a href="products.php" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-slate-700 hover:text-white transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-white"><?php echo $id ? 'Edit Product' : 'New Product'; ?></h1>
    </div>

    <div class="bg-slate-800 rounded-2xl border border-slate-700 p-8 shadow-xl">
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Product Name</label>
                    <input type="text" name="name" required value="<?php echo $product ? $product['name'] : ''; ?>" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Category</label>
                    <select name="category_id" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all">
                        <?php
$cats = $conn->query("SELECT * FROM categories");
while ($c = $cats->fetch_assoc()) {
    $selected = ($product && $product['category_id'] == $c['id']) ? 'selected' : '';
    echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
}
?>
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Price ($)</label>
                    <input type="number" step="0.01" name="price" required value="<?php echo $product ? $product['price'] : ''; ?>" 
                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Description</label>
                    <textarea name="description" rows="4" 
                              class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-600"><?php echo $product ? $product['description'] : ''; ?></textarea>
                </div>

                <!-- Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-400 mb-2">Product Image</label>
                    <div class="flex items-center gap-6">
                        <?php if ($product): ?>
                            <img src="../assets/img/<?php echo $product['image']; ?>" class="w-20 h-20 rounded-xl object-cover border border-slate-700">
                        <?php
endif; ?>
                        <input type="file" name="image" class="block w-full text-sm text-slate-400
                            file:mr-4 file:py-2.5 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-brand-600 file:text-white
                            hover:file:bg-brand-500
                            transition-all cursor-pointer
                        ">
                    </div>
                </div>

                <!-- Availability -->
                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer p-4 bg-slate-900 border border-slate-700 rounded-xl hover:bg-slate-700/50 transition-colors">
                        <div class="relative">
                            <input type="checkbox" name="is_available" class="sr-only peer" <?php echo($product && $product['is_available']) ? 'checked' : ''; ?>>
                            <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </div>
                        <span class="ml-3 text-sm font-medium text-slate-300">Available for Order</span>
                    </label>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-700 flex justify-end gap-4">
                <a href="products.php" class="px-6 py-3 rounded-xl border border-slate-600 text-slate-300 hover:bg-slate-700 hover:text-white transition-all font-medium">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-brand-600 hover:bg-brand-500 text-white rounded-xl shadow-lg shadow-brand-900/40 font-medium transition-all transform hover:-translate-y-1">
                    <?php echo $id ? 'Update Product' : 'Create Product'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

</main></body></html>
