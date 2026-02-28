<?php
$path = './';
include 'includes/header.php';
include 'includes/navbar.php';
require 'config/db.php';
?>

<section class="min-h-screen pt-32 pb-20 bg-slate-900 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-20 right-0 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-slate-950 to-transparent"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="text-center mb-16">
            <span class="text-brand-500 font-semibold tracking-widest uppercase text-sm mb-2 block animate-fade-in-up">Reservations</span>
            <h1 class="font-serif text-4xl md:text-6xl font-bold text-white mb-6 animate-fade-in-up" style="animation-delay: 0.1s;">Book Your Table</h1>
            <p class="text-slate-400 text-lg max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.2s;">
                Secure your spot for an unforgettable dining experience. Choose your preferred table and time.
            </p>
        </div>

        <?php
        $sql = "SELECT * FROM tables ORDER BY table_number";
        $result = $conn->query($sql);
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $statusColor = $row['status'] === 'available' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 
                                  ($row['status'] === 'reserved' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20');
                    $isAvailable = $row['status'] === 'available';
            ?>
                <div class="group relative bg-slate-800/50 backdrop-blur-md border border-slate-700/50 rounded-3xl p-8 hover:bg-slate-800 transition-all duration-300 hover:shadow-2xl hover:shadow-brand-900/10 animate-fade-in-up">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-16 h-16 rounded-2xl bg-slate-900 flex items-center justify-center border border-slate-700 shadow-inner">
                            <i class="fas fa-chair text-2xl text-slate-400 group-hover:text-brand-500 transition-colors"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold border <?php echo $statusColor; ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </div>

                    <h3 class="font-serif text-2xl font-bold text-white mb-2">Table <?php echo $row['table_number']; ?></h3>
                    <p class="text-slate-400 mb-8 flex items-center gap-2">
                        <i class="fas fa-user-friends text-sm"></i> Capacity: <?php echo $row['capacity']; ?> Persons
                    </p>

                    <div class="pt-6 border-t border-slate-700/50">
                        <?php if ($isAvailable): ?>
                            <form action="book_table.php" method="POST" class="space-y-4">
                                <input type="hidden" name="table_id" value="<?php echo $row['id']; ?>">
                                
                                <div>
                                    <label class="block text-slate-400 text-sm mb-1">Date & Time</label>
                                    <input type="datetime-local" name="booking_time" required 
                                           class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all">
                                </div>
                                
                                <button type="submit" class="w-full py-3 bg-brand-600 text-white rounded-xl font-semibold hover:bg-brand-500 transition-all duration-300 shadow-lg shadow-brand-900/20 hover:shadow-brand-500/30 flex items-center justify-center gap-2">
                                    Book Now <i class="fas fa-arrow-right text-xs"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <button disabled class="w-full py-3 bg-slate-700 text-slate-400 rounded-xl font-semibold cursor-not-allowed opacity-50 flex items-center justify-center gap-2">
                                Unavailable <i class="fas fa-lock text-xs"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php
                }
            } else {
                echo '<div class="col-span-3 text-center text-slate-400">No tables found.</div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
