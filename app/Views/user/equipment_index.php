<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>Equipment Catalog - UniEquip Student<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header Banner -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 bg-gray-800/60 border border-gray-700/70 p-6 rounded-2xl shadow-sm">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">University Equipment Catalog</h2>
            <p class="text-gray-400 text-sm mt-1">Browse available laboratory apparatus and sports equipment for your academic or club activities.</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-gray-800/90 border border-gray-700 rounded-2xl p-4 shadow-lg mb-8">
        <form action="<?= site_url('/equipment') ?>" method="get" class="flex flex-col md:flex-row items-center gap-3">
            
            <!-- Search Input -->
            <div class="relative w-full md:w-1/2">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="<?= esc($_GET['search'] ?? '') ?>" placeholder="Search equipment name..." 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-10 pr-4 py-2.5 text-xs text-white focus:outline-none focus:border-blue-500 transition">
            </div>

            <!-- Category Dropdown (Restricted strictly to Lab & Sport) -->
            <div class="w-full md:w-1/3">
                <select name="category" class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-blue-500 transition">
                    <option value="">All Categories</option>
                    <option value="Lab" <?= (isset($_GET['category']) && $_GET['category'] == 'Lab') ? 'selected' : '' ?>>Lab Apparatus</option>
                    <option value="Sport" <?= (isset($_GET['category']) && $_GET['category'] == 'Sport') ? 'selected' : '' ?>>Sports Equipment</option>
                </select>
            </div>

            <!-- Filter & Reset Buttons -->
            <div class="flex items-center space-x-2 w-full md:w-auto">
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow transition w-full md:w-auto">
                    Filter
                </button>
                <a href="<?= site_url('/equipment') ?>" class="bg-gray-700 hover:bg-gray-600 text-gray-300 text-xs font-semibold px-4 py-2.5 rounded-xl transition text-center">
                    Reset
                </a>
            </div>

        </form>
    </div>

    <!-- Equipment Grid / List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (!empty($equipments) && is_array($equipments)): ?>
            <?php foreach ($equipments as $item): ?>
                <?php 
                    $availableQty = (int)($item['available_quantity'] ?? 0);
                    $totalQty     = (int)($item['total_quantity'] ?? 0);
                    $statusLower  = strtolower(trim($item['status'] ?? 'available'));
                ?>
                <div class="bg-gray-800/90 border border-gray-700 rounded-2xl p-5 shadow-md flex flex-col justify-between hover:border-gray-500 transition">
                    <div>
                        <!-- Equipment Image -->
                        <div class="mb-4 w-full h-48 bg-gray-900 rounded-xl overflow-hidden border border-gray-700 flex items-center justify-center">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?= base_url('uploads/' . $item['image']) ?>" alt="<?= esc($item['name']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <i class="fa-solid fa-image text-3xl mb-1"></i>
                                    <span class="text-xs">No Image Available</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex justify-between items-start mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-700 text-gray-300 border border-gray-600">
                                <?= esc($item['category'] ?? 'General') ?>
                            </span>
                            <?php if ($availableQty > 0 && $statusLower === 'available'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-950 text-emerald-300 border border-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span> Available (<?= $availableQty ?> / <?= $totalQty ?>)
                                </span>
                            <?php elseif ($statusLower === 'fully reserved' || ($totalQty > 0 && $availableQty <= 0)): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-950 text-amber-300 border border-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5"></span> Fully Reserved
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-950 text-rose-300 border border-rose-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span> Out of Stock
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 class="text-lg font-bold text-white mb-2"><?= esc($item['name']) ?></h3>
                    </div>

                    <!-- Booking Action Button / Modal Trigger -->
                    <div class="mt-4 pt-4 border-t border-gray-700 flex justify-end">
                        <?php if ($availableQty > 0 && $statusLower === 'available'): ?>
                            <button type="button" onclick="openBookingModal('<?= $item['id'] ?>', '<?= esc($item['name'], 'js') ?>', <?= $availableQty ?>)" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-2 rounded-xl text-xs font-semibold transition shadow">
                                <i class="fa-solid fa-calendar-plus mr-1.5"></i> Request Booking
                            </button>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-700 text-gray-500 py-2 rounded-xl text-xs font-semibold cursor-not-allowed">
                                Unavailable
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full py-12 text-center text-gray-400">
                <i class="fa-solid fa-box-open text-4xl text-gray-600 mb-3"></i>
                <p class="text-sm font-medium">No equipment available matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Booking Modal for Student -->
<div id="bookingModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
            <h3 class="text-lg font-bold text-white flex items-center space-x-2">
                <i class="fa-solid fa-calendar-check text-blue-500"></i>
                <span>Equipment Booking Request</span>
            </h3>
            <button type="button" onclick="closeBookingModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="<?= site_url('/booking/store') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="equipment_id" id="modalEquipmentId">

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Equipment Name</label>
                <input type="text" id="modalEquipmentName" disabled 
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-gray-400 cursor-not-allowed">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Quantity to Borrow</label>
                <input type="number" name="quantity" id="modalQuantity" min="1" value="1" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Start Time / Loan Date</label>
                <input type="datetime-local" name="start_time" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">End Time / Return Date</label>
                <input type="datetime-local" name="end_time" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div class="pt-3 border-t border-gray-700 flex justify-end space-x-3">
                <button type="button" onclick="closeBookingModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-300 bg-gray-700 hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-500 transition shadow">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openBookingModal(id, name, maxStock) {
        document.getElementById('modalEquipmentId').value = id;
        document.getElementById('modalEquipmentName').value = name;
        document.getElementById('modalQuantity').max = maxStock;
        document.getElementById('modalQuantity').value = 1;
        document.getElementById('bookingModal').classList.remove('hidden');
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
    }
</script>
<?= $this->endSection() ?>