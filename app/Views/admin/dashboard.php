<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('title') ?>Admin Dashboard - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        
    <!-- Header Banner -->
    <div class="mb-8 bg-gray-800/60 border border-gray-700/70 p-6 rounded-2xl shadow-sm">
        <h2 class="text-2xl font-bold text-white tracking-tight">Equipment Administration Dashboard</h2>
        <p class="text-gray-400 text-sm mt-1">Real-time overview of laboratory equipment, sports inventory, booking requests, and user directories.</p>
    </div>

    <?php
        $totalCount    = !empty($equipments) ? count($equipments) : 0;
        $labCount      = 0;
        $sportsCount   = 0;
        $lowStockCount = 0;

        if (!empty($equipments) && is_array($equipments)) {
            foreach ($equipments as $item) {
                $cat      = strtolower($item['category'] ?? '');
                $availQty = (int)($item['available_quantity'] ?? $item['total_quantity'] ?? 0);

                if ($cat === 'lab') $labCount++;
                if ($cat === 'sport') $sportsCount++;
                if ($availQty <= 2) $lowStockCount++;
            }
        }
    ?>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
        
        <div class="bg-gray-800/90 border border-gray-700/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-gray-400 tracking-wider">Total Equipment</span>
                <p class="text-3xl font-extrabold text-blue-400 mt-1"><?= $totalCount ?></p>
            </div>
            <div class="p-3 bg-blue-600/20 text-blue-400 rounded-xl">
                <i class="fa-solid fa-cubes text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-gray-400 tracking-wider">Lab Apparatus</span>
                <p class="text-3xl font-extrabold text-cyan-400 mt-1"><?= $labCount ?></p>
            </div>
            <div class="p-3 bg-cyan-600/20 text-cyan-400 rounded-xl">
                <i class="fa-solid fa-flask-vial text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-gray-400 tracking-wider">Sports Equipment</span>
                <p class="text-3xl font-extrabold text-emerald-400 mt-1"><?= $sportsCount ?></p>
            </div>
            <div class="p-3 bg-emerald-600/20 text-emerald-400 rounded-xl">
                <i class="fa-solid fa-basketball text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800 p-5 rounded-xl border border-gray-700 shadow hover:border-gray-500 transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs uppercase font-semibold text-gray-400 tracking-wider">Bookings</span>
                    <i class="fa-solid fa-clipboard-list text-amber-400 text-sm"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-200 mt-1">Approval Portal</h3>
            </div>
            <a href="<?= site_url('/admin/bookings') ?>" class="mt-3 inline-block bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-amber-500 transition text-center shadow">
                Manage Requests
            </a>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs uppercase font-semibold text-gray-400 tracking-wider">Low Stock Watch</span>
                <p class="text-3xl font-extrabold text-rose-400 mt-1"><?= $lowStockCount ?></p>
            </div>
            <div class="p-3 bg-rose-600/20 text-rose-400 rounded-xl">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
        </div>

    </div>

    <!-- Inventory Table Section -->
    <div class="bg-gray-800/90 border border-gray-700 rounded-2xl shadow-md overflow-hidden">
        
        <div class="p-5 border-b border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-bold text-lg text-white">Registered Equipment Catalog</h3>
                <p class="text-xs text-gray-400 mt-0.5">Live records synchronized from database</p>
            </div>

            <div class="relative w-full sm:w-72">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
                <input type="text" id="dashboardSearch" onkeyup="filterDashboardTable()" placeholder="Search by name or category..." 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-9 pr-3.5 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="dashboardTable" class="w-full text-left text-sm text-gray-300">
                <thead class="bg-gray-700 text-gray-300 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">#</th>
                        <th class="px-6 py-3.5">Equipment Details</th>
                        <th class="px-6 py-3.5">Category</th>
                        <th class="px-6 py-3.5 text-center">Available / Total</th>
                        <th class="px-6 py-3.5">Stock Status</th>
                        <th class="px-6 py-3.5 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-sm">
                    <?php if (!empty($equipments) && is_array($equipments)): ?>
                        <?php $i = 1; foreach ($equipments as $item): ?>
                            <?php 
                                $totalQty    = (int)($item['total_quantity'] ?? 0);
                                $availQty    = (int)($item['available_quantity'] ?? $totalQty);
                                $statusLower = strtolower(trim($item['status'] ?? 'available'));
                            ?>
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-gray-400 text-xs"><?= $i++ ?></td>
                                <td class="px-6 py-4 font-semibold text-white">
                                    <?= esc($item['name'] ?? 'Unnamed Asset') ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-gray-700 text-gray-200 border border-gray-600">
                                        <?= esc($item['category'] ?? 'General') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-bold <?= $availQty <= 2 ? 'text-rose-400' : 'text-emerald-400' ?>">
                                    <?= $availQty ?> <span class="text-gray-500 font-normal">/ <?= $totalQty ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($totalQty <= 0 || $statusLower === 'out of stock'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-950 text-rose-300 border border-rose-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span>
                                            Out of Stock
                                        </span>
                                    <?php elseif ($availQty <= 0 || $statusLower === 'fully reserved'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-950 text-amber-300 border border-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5"></span>
                                            Fully Reserved
                                        </span>
                                    <?php elseif ($availQty <= 2): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-950 text-amber-300 border border-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5"></span>
                                            Low Stock (<?= $availQty ?> left)
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-950 text-emerald-300 border border-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                                            Available
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= site_url('/equipment') ?>" class="inline-flex items-center space-x-1 text-xs text-blue-400 hover:text-blue-300 font-medium hover:underline">
                                        <span>Manage</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-box-open text-4xl text-gray-600 mb-3"></i>
                                    <p class="text-sm font-semibold text-gray-300">No equipment found in the database.</p>
                                    <p class="text-xs text-gray-500 mt-1">Get started by registering your first laboratory or sports apparatus.</p>
                                    <a href="<?= site_url('/equipment') ?>" class="mt-4 inline-flex items-center space-x-1.5 text-xs bg-blue-600 hover:bg-blue-500 text-white font-medium px-3.5 py-2 rounded-lg transition shadow">
                                        <i class="fa-solid fa-plus text-xs"></i>
                                        <span>Add Equipment</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3.5 bg-gray-800 border-t border-gray-700 flex justify-between items-center text-xs text-gray-400">
            <span>Showing active inventory records</span>
            <span class="flex items-center space-x-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Database Live</span>
            </span>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function filterDashboardTable() {
        const input = document.getElementById("dashboardSearch");
        const filter = input.value.toLowerCase();
        const table = document.getElementById("dashboardTable");
        const tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            const tdName = tr[i].getElementsByTagName("td")[1];
            const tdCategory = tr[i].getElementsByTagName("td")[2];
            if (tdName || tdCategory) {
                const nameText = tdName ? tdName.textContent || tdName.innerText : "";
                const categoryText = tdCategory ? tdCategory.textContent || tdCategory.innerText : "";
                if (nameText.toLowerCase().indexOf(filter) > -1 || categoryText.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: <?= json_encode(session()->getFlashdata('success')) ?>,
            background: '#1f2937',
            color: '#f3f4f6',
            confirmButtonColor: '#2563eb',
            timer: 3500,
            timerProgressBar: true
        });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Attention',
            text: <?= json_encode(session()->getFlashdata('error')) ?>,
            background: '#1f2937',
            color: '#f3f4f6',
            confirmButtonColor: '#e11d48'
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>