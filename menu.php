<?php
$path = './';
include 'includes/header.php';
include 'includes/navbar.php';
require 'config/db.php';

// Filter
$category_id = isset($_GET['category']) ? $_GET['category'] : null;
$where_clause = "WHERE is_available=1";
if ($category_id && $category_id !== "all") {
    $where_clause .= " AND category_id=$category_id";
}
else {
    $category_id = null;
}

// Fetch Categories
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="relative bg-slate-900 py-32 pt-40 overflow-hidden">
    <div class="container mx-auto px-6 text-center relative z-10">
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-6 animate-fade-in-up">Our Menu</h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg animate-fade-in-up" style="animation-delay: 0.2s;">Curated selections for the discerning palate.</p>
    </div>
    <!-- Decorative background elements -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-600/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-slate-700/20 rounded-full blur-3xl"></div>
</div>

<div class="container mx-auto px-6 py-12 -mt-10 relative z-20">
    <!-- Filters -->
    <div class="flex flex-wrap justify-center gap-4 mb-16 animate-fade-in-up" style="animation-delay: 0.4s;">
        <a href="menu.php?category=all" 
           class="px-6 py-2.5 rounded-full border transition-all duration-300 <?php echo !$category_id ? 'bg-brand-600 text-white border-brand-600 shadow-lg shadow-brand-500/20' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700 hover:text-white'; ?>">
           All Items
        </a>
        <?php
if ($categories->num_rows > 0) {
    while ($cat = $categories->fetch_assoc()) {
        $isActive = ($category_id == $cat['id']);
        $classes = $isActive
            ? 'bg-brand-600 text-white border-brand-600 shadow-lg shadow-brand-500/20'
            : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700 hover:text-white';
        echo "<a href='menu.php?category={$cat['id']}' 
                         class='px-6 py-2.5 rounded-full border transition-all duration-300 {$classes}'>
                         {$cat['name']}
                      </a>";
    }
}
?>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        <?php
$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where_clause ORDER BY p.created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
                <div class="group bg-slate-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-brand-900/10 transition-all duration-300 border border-slate-700/50 flex flex-col h-full animate-fade-in-up">
                    <div class="relative h-56 overflow-hidden">
                        <img src="assets/img/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60"></div>
                        <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur text-white text-xs px-2 py-1 rounded border border-slate-700">
                            <?php echo $row['category_name']; ?>
                        </span>
                        <?php if (!$row['is_available']): ?>
                            <span class="absolute inset-0 bg-slate-900/80 flex items-center justify-center text-white font-bold tracking-wider">SOLD OUT</span>
                        <?php
        endif; ?>
                    </div>
                    
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-serif text-xl font-bold text-white group-hover:text-brand-400 transition-colors"><?php echo $row['name']; ?></h3>
                            <span class="text-brand-500 font-bold text-lg">$<?php echo $row['price']; ?></span>
                        </div>
                        <p class="text-slate-400 text-sm mb-6 line-clamp-2 flex-grow"><?php echo $row['description']; ?></p>
                        
                        <?php if ($row['is_available']): ?>
                        <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="w-full block text-center bg-slate-700 hover:bg-brand-600 text-white font-medium py-3 rounded-lg transition-all duration-300 transform group-hover:-translate-y-1 shadow-md hover:shadow-lg">
                            Add to Cart
                        </a>
                        <?php
        else: ?>
                        <button disabled class="w-full block text-center bg-slate-800 text-slate-500 font-medium py-3 rounded-lg cursor-not-allowed border border-slate-700">
                            Unavailable
                        </button>
                        <?php
        endif; ?>
                    </div>
                </div>
                <?php
    }
}
else {
?>
            <div class="col-span-full py-20 text-center animate-fade-in-up">
                <div class="text-6xl text-slate-700 mb-4"><i class="fas fa-utensils"></i></div>
                <p class="text-xl text-slate-400 mb-4">No items found in this section.</p>
                <a href="menu.php?category=all" class="text-brand-500 hover:text-brand-400 hover:underline transition-colors">View all items</a>
            </div>
            <?php
}
?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
