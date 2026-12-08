<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('title') ?>User Management - UniEquip Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 bg-gray-800/60 border border-gray-700/70 p-6 rounded-2xl shadow-sm">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">System User Directory</h2>
            <p class="text-gray-400 text-sm mt-1">Manage student identities, administrator credentials, and role-based permissions.</p>
        </div>
        <a href="<?= site_url('/dashboard') ?>" class="inline-flex items-center space-x-2 bg-gray-700 hover:bg-gray-600 text-gray-200 px-4 py-2.5 rounded-xl text-xs font-semibold transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-gray-800/90 border border-gray-700 rounded-2xl shadow-md overflow-hidden">
        
        <!-- Table Toolbar -->
        <div class="p-5 border-b border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-bold text-lg text-white">Registered Accounts</h3>
                <p class="text-xs text-gray-400 mt-0.5">Total accounts: <?= !empty($users) ? count($users) : 0 ?></p>
            </div>

            <div class="relative w-full sm:w-72">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
                <input type="text" id="userSearch" onkeyup="filterUserTable()" placeholder="Search by name, email, or IC..." 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-9 pr-3.5 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="userTable" class="w-full text-left text-sm text-gray-300">
                <thead class="bg-gray-700 text-gray-200 uppercase text-xs">
                    <tr>
                        <th class="py-3.5 px-6">#</th>
                        <th class="py-3.5 px-6">User Profile</th>
                        <th class="py-3.5 px-6">IC / Identity</th>
                        <th class="py-3.5 px-6">Phone</th>
                        <th class="py-3.5 px-6 text-center">Role</th>
                        <th class="py-3.5 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php $i = 1; foreach ($users as $u): ?>
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="py-4 px-6 text-gray-400 text-xs"><?= $i++ ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-white"><?= esc($u['name']) ?></div>
                                    <div class="text-xs text-gray-400"><?= esc($u['email']) ?></div>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-300">
                                    <?= esc($u['ic_number'] ?? '—') ?>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-300">
                                    <?= esc($u['phone'] ?? '—') ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <form action="<?= site_url('/admin/users/update-role') ?>" method="post" class="inline-block">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <!-- Penyelarasan role: Hanya 'student' dan 'admin' sahaja -->
                                        <select name="role" onchange="this.form.submit()" class="text-xs font-semibold rounded-lg px-2.5 py-1 border transition cursor-pointer <?= $u['role'] === 'admin' ? 'bg-amber-950 text-amber-300 border-amber-800' : 'bg-blue-950 text-blue-300 border-blue-800' ?>">
                                            <option value="student" <?= $u['role'] === 'student' ? 'selected' : '' ?>>student</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php if ((int)$u['id'] !== (int)session()->get('id')): ?>
                                        <button type="button" onclick="confirmDeleteUser(<?= $u['id'] ?>, '<?= esc($u['name']) ?>')" class="text-rose-400 hover:text-rose-300 p-1.5 rounded-lg hover:bg-rose-950/40 transition" title="Delete Account">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                        <form id="delete-user-form-<?= $u['id'] ?>" action="<?= site_url('/admin/users/delete') ?>" method="post" class="hidden">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500 font-mono">(Current)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                No registered users found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Search Filter
    function filterUserTable() {
        const input = document.getElementById("userSearch");
        const filter = input.value.toLowerCase();
        const table = document.getElementById("userTable");
        const tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            const tdProfile = tr[i].getElementsByTagName("td")[1];
            const tdIc = tr[i].getElementsByTagName("td")[2];
            if (tdProfile || tdIc) {
                const profileText = tdProfile ? tdProfile.textContent || tdProfile.innerText : "";
                const icText = tdIc ? tdIc.textContent || tdIc.innerText : "";
                if (profileText.toLowerCase().indexOf(filter) > -1 || icText.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    // Delete Confirmation
    function confirmDeleteUser(id, name) {
        Swal.fire({
            title: 'Delete User Account?',
            text: `Are you sure you want to delete ${name}? This action cannot be reversed.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            background: '#1f2937',
            color: '#f3f4f6'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-user-form-${id}`).submit();
            }
        });
    }

    // Flash Messages
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: <?= json_encode(session()->getFlashdata('success')) ?>,
            background: '#1f2937',
            color: '#f3f4f6',
            confirmButtonColor: '#2563eb',
            timer: 3000
        });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: <?= json_encode(session()->getFlashdata('error')) ?>,
            background: '#1f2937',
            color: '#f3f4f6',
            confirmButtonColor: '#e11d48'
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>