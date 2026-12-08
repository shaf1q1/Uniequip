<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>Student Portal - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        
    <!-- Welcome Hero Banner -->
    <div class="bg-gradient-to-r from-blue-900/40 to-gray-800/80 border border-blue-700/30 p-6 rounded-2xl shadow-sm mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Campus Equipment Booking Portal</h2>
            <p class="text-gray-300 text-sm mt-1">Reserve lab equipment, apparatus, and sports gear for your academic activities.</p>
        </div>
        <a href="<?= site_url('/equipment') ?>" class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition shadow-md">
            <i class="fa-solid fa-magnifying-glass text-xs"></i>
            <span>Explore Catalog</span>
        </a>
    </div>

    <!-- Student Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Browse Inventory -->
        <div class="bg-gray-800/90 border border-gray-700 hover:border-blue-500/50 rounded-xl p-6 shadow-sm flex flex-col justify-between transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-blue-600/20 text-blue-400 flex items-center justify-center mb-4 text-2xl">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Browse Inventory</h3>
                <p class="text-gray-400 text-xs leading-relaxed">Browse laboratory apparatus and sports equipment catalogs and check real-time stock availability before booking.</p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-700/60 flex justify-between items-center">
                <span class="inline-flex items-center text-xs font-medium text-emerald-400 bg-emerald-950/60 border border-emerald-800 px-2.5 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                    Available
                </span>
                <a href="<?= site_url('/equipment') ?>" class="inline-flex items-center space-x-1.5 text-xs font-semibold text-blue-400 hover:text-blue-300 transition">
                    <span>View Items</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: My Bookings -->
        <div class="bg-gray-800/90 border border-gray-700 hover:border-amber-500/50 rounded-xl p-6 shadow-sm flex flex-col justify-between transition">
            <div>
                <div class="w-12 h-12 rounded-xl bg-amber-600/20 text-amber-400 flex items-center justify-center mb-4 text-2xl">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">My Bookings</h3>
                <p class="text-gray-400 text-xs leading-relaxed">Check the status of your equipment loan requests, pickup QR codes, and return deadlines.</p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-700/60 flex justify-between items-center">
                <span class="text-xs text-gray-400">Active History</span>
                <a href="<?= site_url('/booking/history') ?>" class="inline-flex items-center space-x-1.5 text-xs font-semibold text-amber-400 hover:text-amber-300 transition">
                    <span>View History</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Borrowing Policy -->
        <div class="bg-gray-800/90 border border-gray-700 rounded-xl p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 rounded-xl bg-purple-600/20 text-purple-400 flex items-center justify-center mb-4 text-2xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Borrowing Policy</h3>
                <p class="text-gray-400 text-xs leading-relaxed">All equipment must be returned in good condition on time. Late returns incur an automatic fine of RM 5.00 per day.</p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-700/60 flex items-center justify-between text-xs text-gray-400">
                <span>Loan Limit:</span>
                <strong class="text-gray-200">Min 1 Hour – Max 14 Days</strong>
            </div>
        </div>

    </div>

</div>
<?= $this->endSection() ?>