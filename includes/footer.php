    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 mt-auto relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-brand-500 to-transparent opacity-50"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div class="space-y-4">
                    <h3 class="font-serif text-3xl font-bold text-brand-500">Resto.</h3>
                    <p class="text-slate-400 leading-relaxed">
                        Elevating gastronomy to an art form. Experience the symphony of flavors in every bite.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-brand-400 hover:bg-brand-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-brand-400 hover:bg-brand-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-brand-400 hover:bg-brand-500 hover:text-white transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-serif text-xl font-semibold text-white mb-6">Explore</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-slate-400 hover:text-brand-400 transition-colors flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-brand-500 mr-2 opacity-0 hover:opacity-100 transition-opacity"></span>Menu</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-brand-400 transition-colors flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-brand-500 mr-2 opacity-0 hover:opacity-100 transition-opacity"></span>Reservations</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-brand-400 transition-colors flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-brand-500 mr-2 opacity-0 hover:opacity-100 transition-opacity"></span>Private Dining</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-brand-400 transition-colors flex items-center"><span class="w-1.5 h-1.5 rounded-full bg-brand-500 mr-2 opacity-0 hover:opacity-100 transition-opacity"></span>Chefs</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-serif text-xl font-semibold text-white mb-6">Visit Us</h4>
                    <ul class="space-y-4 text-slate-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1.5 mr-3 text-brand-500"></i>
                            <span>123 Culinary Avenue,<br>Gourmet District, NY 10012</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-brand-500"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-brand-500"></i>
                            <span>reservations@resto.com</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="font-serif text-xl font-semibold text-white mb-6">Newsletter</h4>
                    <p class="text-slate-400 mb-4 text-sm">Subscribe for seasonal menus and exclusive events.</p>
                    <form class="flex flex-col space-y-3">
                        <input type="email" placeholder="Your email address" class="bg-slate-800 border border-slate-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all placeholder-slate-500">
                        <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-300 shadow-lg shadow-brand-900/50 hover:shadow-brand-500/30">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; <?php echo date('Y'); ?> Resto Group. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-brand-400 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-brand-400 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Custom Scripts -->
    <script>
        // Check for saved theme
        /* Not strictly needed for this tailored dark mode, but good practice */
    </script>
</body>
</html>
