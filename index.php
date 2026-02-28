<?php
$path = './';
include 'includes/header.php';
include 'includes/navbar.php'; /* Navbar handles session check */
require 'config/db.php';
?>

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Image with Parallax Effect -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1544148103-0773bf10d330?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80" 
             alt="Fine Dining" 
             class="w-full h-full object-cover opacity-60 scale-105 animate-float-slow"> <!-- Custom float animation defined in header -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 text-center mt-20">
        <span class="inline-block py-1 px-3 rounded-full bg-brand-500/20 text-brand-400 text-sm font-semibold tracking-wider mb-6 border border-brand-500/30 animate-fade-in-up" style="animation-delay: 0.1s;">EST. 2024</span>
        
        <h1 class="font-serif text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-8 leading-tight animate-fade-in-up" style="animation-delay: 0.2s;">
            Taste the <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-300 via-brand-500 to-brand-300">Extraordinary</span>
        </h1>
        
        <p class="text-lg md:text-xl text-slate-300 max-w-2xl mx-auto mb-10 font-light leading-relaxed animate-fade-in-up" style="animation-delay: 0.3s;">
            Experience a symphony of flavors crafted with passion. Where culinary art meets modern luxury in an unforgettable atmosphere.
        </p>
        
        <div class="flex flex-col md:flex-row justify-center items-center gap-4 animate-fade-in-up" style="animation-delay: 0.4s;">
            <a href="menu.php" class="group relative px-8 py-4 bg-brand-600 text-white rounded-full font-semibold overflow-hidden shadow-lg shadow-brand-900/50 hover:shadow-brand-500/30 transition-all duration-300">
                <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                <span class="relative">View Full Menu</span>
            </a>
            <a href="#about" class="px-8 py-4 border border-slate-600 text-slate-300 rounded-full font-medium hover:border-brand-500 hover:text-brand-400 transition-all duration-300 backdrop-blur-sm">
                Our Story
            </a>
        </div>
    </div>
    
    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-slate-500">
        <i class="fas fa-chevron-down text-xl"></i>
    </div>
</section>

<!-- Featured Dishes -->
<section class="py-24 bg-slate-900 relative">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mb-4">Signature Dishes</h2>
            <div class="w-24 h-1 bg-brand-500 mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php
$sql = "SELECT * FROM products LIMIT 3";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
                    <div class="group relative bg-slate-800 rounded-3xl overflow-hidden shadow-2xl hover:shadow-brand-900/20 transition-all duration-500 transform hover:-translate-y-2">
                        <!-- Image -->
                        <div class="relative h-64 overflow-hidden">
                            <img src="assets/img/<?php echo $row['image']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php echo $row['name']; ?>">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-80"></div>
                            <div class="absolute top-4 right-4 bg-white/10 backdrop-blur-md text-white px-3 py-1 rounded-full text-sm font-semibold border border-white/20">
                                $<?php echo $row['price']; ?>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-8 relative">
                            <div class="absolute -top-10 left-8">
                                <button class="w-14 h-14 rounded-full bg-brand-500 text-white flex items-center justify-center shadow-lg shadow-brand-500/40 hover:bg-brand-400 hover:scale-110 transition-all duration-300">
                                    <i class="fas fa-plus text-xl"></i>
                                </button>
                            </div>
                            
                            <h3 class="font-serif text-2xl font-bold text-white mb-3 mt-2"><?php echo $row['name']; ?></h3>
                            <p class="text-slate-400 mb-6 line-clamp-2"><?php echo $row['description']; ?></p>
                            
                            <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="inline-flex items-center text-brand-400 font-medium hover:text-brand-300 transition-colors group-hover:translate-x-2 duration-300">
                                Order Now <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>
                    </div>
                    <?php
    }
}
else {
    echo '<p class="text-white text-center col-span-3">No featured dishes available.</p>';
}
?>
        </div>
    </div>
</section>

<!-- Immersive About Section -->
<section id="about" class="py-24 bg-slate-950 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/2 h-full bg-brand-900/5 blur-[120px]"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row items-center gap-16">
            <div class="md:w-1/2 relative">
                <div class="absolute inset-0 border-2 border-brand-500/20 rounded-3xl transform translate-x-4 translate-y-4"></div>
                <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="relative rounded-3xl shadow-2xl w-full object-cover z-10" alt="Chef Plating">
            </div>
            
            <div class="md:w-1/2">
                <span class="text-brand-500 font-semibold tracking-widest uppercase text-sm mb-2 block">Our Philosophy</span>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mb-6">Crafting Memories <br> Through Food</h2>
                <p class="text-slate-400 text-lg leading-relaxed mb-6">
                    Founded in 2024, Resto began with a simple mission: to create a dining experience that engages all senses. We source our ingredients from local artisans and transformative farmers who share our passion for quality.
                </p>
                <div class="grid grid-cols-2 gap-8 mt-8 border-t border-slate-800 pt-8">
                    <div>
                        <span class="block text-4xl font-bold text-white mb-1">15+</span>
                        <span class="text-slate-500 text-sm uppercase tracking-wider">Years Experience</span>
                    </div>
                    <div>
                        <span class="block text-4xl font-bold text-white mb-1">100%</span>
                        <span class="text-slate-500 text-sm uppercase tracking-wider">Fresh Ingredients</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Simple Motion One Animations
    const { animate, inView } = Motion;
    
    inView("section", ({ target }) => {
        animate(
            target.querySelectorAll("h2, p, .group"),
            { opacity: [0, 1], y: [50, 0] },
            { duration: 0.8, delay: 0.1, easing: "ease-out" }
        )
    });
</script>

<?php include 'includes/footer.php'; ?>
