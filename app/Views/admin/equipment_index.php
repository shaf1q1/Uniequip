<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('title') ?>Equipment Inventory - UniEquip Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">

    <?php
        $totalCount    = !empty($equipments) ? count($equipments) : 0;
        $labCount      = 0;
        $sportsCount   = 0;
        $lowStockCount = 0;

        if (!empty($equipments) && is_array($equipments)) {
            foreach ($equipments as $item) {
                $cat      = strtolower(trim($item['category'] ?? ''));
                $availQty = (int)($item['available_quantity'] ?? $item['total_quantity'] ?? 0);

                if (str_contains($cat, 'lab')) $labCount++;
                if (str_contains($cat, 'sport')) $sportsCount++;
                if ($availQty <= 2) $lowStockCount++;
            }
        }
    ?>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-8">
        <div class="bg-gray-800/90 border border-gray-700/80 hover:border-blue-500/40 rounded-xl p-5 shadow-sm flex items-center justify-between transition">
            <div>
                <p class="text-[11px] uppercase font-semibold text-gray-400 tracking-wider">Total Equipment</p>
                <p class="text-3xl font-extrabold text-white mt-1"><?= $totalCount ?></p>
            </div>
            <div class="w-12 h-12 flex items-center justify-center bg-blue-600/15 border border-blue-500/20 text-blue-400 rounded-xl">
                <i class="fa-solid fa-cubes text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 hover:border-cyan-500/40 rounded-xl p-5 shadow-sm flex items-center justify-between transition">
            <div>
                <p class="text-[11px] uppercase font-semibold text-gray-400 tracking-wider">Lab Apparatus</p>
                <p class="text-3xl font-extrabold text-cyan-400 mt-1"><?= $labCount ?></p>
            </div>
            <div class="w-12 h-12 flex items-center justify-center bg-cyan-600/15 border border-cyan-500/20 text-cyan-400 rounded-xl">
                <i class="fa-solid fa-flask-vial text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 hover:border-amber-500/40 rounded-xl p-5 shadow-sm flex items-center justify-between transition">
            <div>
                <p class="text-[11px] uppercase font-semibold text-gray-400 tracking-wider">Sports Equipment</p>
                <p class="text-3xl font-extrabold text-amber-400 mt-1"><?= $sportsCount ?></p>
            </div>
            <div class="w-12 h-12 flex items-center justify-center bg-amber-600/15 border border-amber-500/20 text-amber-400 rounded-xl">
                <i class="fa-solid fa-volleyball text-xl"></i>
            </div>
        </div>

        <div class="bg-gray-800/90 border border-gray-700/80 hover:border-rose-500/40 rounded-xl p-5 shadow-sm flex items-center justify-between transition">
            <div>
                <p class="text-[11px] uppercase font-semibold text-gray-400 tracking-wider">Low Stock Watch</p>
                <p class="text-3xl font-extrabold text-rose-400 mt-1"><?= $lowStockCount ?></p>
            </div>
            <div class="w-12 h-12 flex items-center justify-center bg-rose-600/15 border border-rose-500/20 text-rose-400 rounded-xl">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Layout Grid: Form (1/3) & Inventory Table (2/3) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Add New Item Form -->
        <div class="bg-gray-800/90 border border-gray-700/80 rounded-2xl p-6 shadow-md h-fit">
            <div class="border-b border-gray-700/80 pb-4 mb-5 flex items-center space-x-3">
                <div class="w-9 h-9 rounded-lg bg-blue-600/15 border border-blue-500/20 text-blue-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-plus text-sm"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">Add New Equipment</h2>
                    <p class="text-xs text-gray-400">Register new lab or sports asset</p>
                </div>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="mb-4 p-3.5 bg-rose-950/80 border border-rose-800 rounded-xl text-rose-300 text-xs">
                    <p class="font-bold mb-1">Please fix the following:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php foreach ((array)session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 p-3.5 bg-rose-950/80 border border-rose-800 rounded-xl text-rose-300 text-xs">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('/equipment/store') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Equipment Name</label>
                    <input type="text" name="name" value="<?= old('name') ?>" placeholder="e.g., Digital Microscope X200" required
                           class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Category</label>
                    <select name="category" required
                            class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition cursor-pointer">
                        <option value="">-- Choose Category --</option>
                        <option value="Lab" <?= old('category') === 'Lab' ? 'selected' : '' ?>>Lab Apparatus</option>
                        <option value="Sport" <?= old('category') === 'Sport' ? 'selected' : '' ?>>Sports Equipment</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Total Quantity / Units</label>
                    <input type="number" name="total_quantity" min="1" value="<?= old('total_quantity') ?? '1' ?>" required
                           class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
                </div>

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Equipment Image</label>
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-xl bg-gray-900 border border-gray-700 flex items-center justify-center overflow-hidden shrink-0">
                            <img id="addImgPreview" src="" alt="Preview" class="w-full h-full object-cover hidden">
                            <i id="addImgPlaceholder" class="fa-regular fa-image text-gray-500 text-base"></i>
                        </div>
                        <input type="file" name="image" accept="image/*" onchange="previewAddImage(event)"
                               class="w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 transition cursor-pointer">
                    </div>
                </div>

                <button type="submit" class="w-full mt-2 inline-flex justify-center items-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white py-2.5 rounded-xl font-semibold text-sm transition shadow-md">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save to Inventory</span>
                </button>
            </form>
        </div>

        <!-- Right Column: Equipment Table & Search Filter -->
        <div class="lg:col-span-2 bg-gray-800/90 border border-gray-700/80 rounded-2xl p-6 shadow-md flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-gray-700/80 pb-4 mb-5">
                    <div>
                        <h2 class="text-base font-bold text-white">Inventory Catalog</h2>
                        <p class="text-xs text-gray-400">View and monitor current university assets</p>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
                        <input type="text" id="tableSearch" onkeyup="filterTable()" placeholder="Quick search..."
                               class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-9 pr-3 py-1.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-700/80">
                    <table id="equipmentTable" class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-700/60 text-gray-300 uppercase text-[11px] tracking-wider">
                            <tr>
                                <th class="py-3.5 px-4 w-12">#</th>
                                <th class="py-3.5 px-4">Item Details</th>
                                <th class="py-3.5 px-4">Category</th>
                                <th class="py-3.5 px-4 text-center">Available / Total</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/70 text-sm">
                            <?php if (!empty($equipments) && is_array($equipments)): ?>
                                <?php $i = 1; foreach ($equipments as $item): ?>
                                    <?php
                                        $totalQty    = (int)($item['total_quantity'] ?? 0);
                                        $availQty    = (int)($item['available_quantity'] ?? $totalQty);
                                        $statusLower = strtolower(trim($item['status'] ?? 'available'));
                                    ?>
                                    <tr class="hover:bg-gray-700/40 transition">
                                        <td class="py-3.5 px-4 text-gray-400 text-xs"><?= $i++ ?></td>
                                        <td class="py-3.5 px-4 font-semibold text-white">
                                            <div class="flex items-center space-x-3">
                                                <?php if (!empty($item['image'])): ?>
                                                    <img src="<?= base_url('uploads/' . $item['image']) ?>" alt="Img" class="w-10 h-10 object-cover rounded-lg border border-gray-600/80 shadow-sm flex-shrink-0">
                                                <?php else: ?>
                                                    <div class="w-10 h-10 bg-gray-700/80 border border-gray-600/50 rounded-lg flex items-center justify-center text-gray-400 text-[10px] flex-shrink-0">No Img</div>
                                                <?php endif; ?>
                                                <span><?= esc($item['name'] ?? 'Unnamed Item') ?></span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-gray-700/80 text-gray-200 border border-gray-600/80">
                                                <?= esc($item['category'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center font-bold <?= $availQty <= 2 ? 'text-rose-400' : 'text-emerald-400' ?>">
                                            <?= $availQty ?> <span class="text-gray-500 font-normal">/ <?= $totalQty ?></span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <?php if ($availQty > 0 && $statusLower === 'available'): ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-950/90 text-emerald-300 border border-emerald-800/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                                                    Available
                                                </span>
                                            <?php elseif ($statusLower === 'fully reserved' || ($totalQty > 0 && $availQty <= 0)): ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-950/90 text-amber-300 border border-amber-800/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5"></span>
                                                    Fully Reserved
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-950/90 text-rose-300 border border-rose-800/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span>
                                                    Out of Stock
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                            <button type="button"
                                                    onclick='openEditModal(<?= (int)$item['id'] ?>, <?= json_encode($item['name']) ?>, <?= json_encode($item['category'] ?? 'Lab') ?>, <?= $totalQty ?>)'
                                                    title="Edit Item" class="text-blue-400 hover:text-white hover:bg-blue-600/80 p-2 rounded-lg transition">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button"
                                                    onclick="confirmDelete('<?= site_url('/equipment/delete/' . $item['id']) ?>')"
                                                    title="Delete Item" class="text-rose-400 hover:text-white hover:bg-rose-600/80 p-2 rounded-lg transition">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fa-solid fa-inbox text-4xl text-gray-600 mb-3"></i>
                                            <p class="text-sm font-medium">No equipment records found.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-700/70 flex justify-between items-center text-xs text-gray-400">
                <span>Showing <?= $totalCount ?> inventory record<?= $totalCount === 1 ? '' : 's' ?></span>
                <span class="flex items-center space-x-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Database connected</span>
                </span>
            </div>
        </div>

    </div>
</main>

<!-- Edit Equipment Modal -->
<div id="editModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
            <h3 class="text-lg font-bold text-white flex items-center space-x-2">
                <i class="fa-solid fa-pen-to-square text-blue-500"></i>
                <span>Edit Equipment</span>
            </h3>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editForm" method="post" enctype="multipart/form-data" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Equipment Name</label>
                <input type="text" name="name" id="editName" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Category</label>
                <select name="category" id="editCategory" required class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
                    <option value="Lab">Lab Apparatus</option>
                    <option value="Sport">Sports Equipment</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Total Physical Units</label>
                <input type="number" name="total_quantity" id="editQuantity" min="0" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">New Image (Optional)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 transition cursor-pointer">
            </div>

            <div class="pt-3 border-t border-gray-700 flex justify-end space-x-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-300 bg-gray-700 hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-500 transition shadow">
                    Update Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewAddImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const preview = document.getElementById('addImgPreview');
        const placeholder = document.getElementById('addImgPlaceholder');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    }

    function filterTable() {
        const input = document.getElementById("tableSearch");
        const filter = input.value.toLowerCase();
        const table = document.getElementById("equipmentTable");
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

    function openEditModal(id, name, category, quantity) {
        document.getElementById('editForm').action = "<?= site_url('/equipment/update/') ?>" + id;
        document.getElementById('editName').value = name;
        document.getElementById('editCategory').value = category;
        document.getElementById('editQuantity').value = quantity;

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    function confirmDelete(deleteUrl) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This equipment record will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            background: '#1f2937',
            color: '#f3f4f6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteUrl;
            }
        });
    }
</script>
<?= $this->endSection() ?>