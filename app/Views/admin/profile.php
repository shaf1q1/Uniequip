<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('title') ?>Admin Profile - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $user     = isset($user) && is_array($user) ? $user : [];
    $name     = $user['name'] ?? session()->get('name') ?? 'Administrator';
    $email    = $user['email'] ?? session()->get('email') ?? '-';
    $initials = strtoupper(substr(trim($name), 0, 1));
?>
<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 w-full space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-gray-700/80">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-amber-400 mb-1">Administration</p>
            <h1 class="text-2xl font-bold text-white tracking-tight">Administrator Profile</h1>
            <p class="text-gray-400 text-sm mt-1">Manage your administrator account details and portal credentials.</p>
        </div>
        <button type="button" onclick="toggleAdminEditModal()"
                class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow transition shrink-0">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Profile</span>
        </button>
    </div>

    <!-- Main Corporate Profile Card -->
    <div class="bg-gray-800/90 border border-gray-700/80 rounded-2xl shadow-xl overflow-hidden">

        <!-- Subtle Executive Banner -->
        <div class="px-6 sm:px-8 py-6 bg-gradient-to-r from-gray-800 via-gray-800/90 to-gray-900 border-b border-gray-700/80">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-2xl bg-gray-900 border border-gray-700 flex items-center justify-center text-amber-400 text-2xl font-bold shadow-inner shrink-0">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-xl font-bold text-white tracking-tight"><?= esc($name) ?></h2>
                            <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-950/90 text-emerald-300 border border-emerald-800/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>Active & Verified</span>
                            </span>
                        </div>
                        <p class="text-gray-400 text-xs mt-1 flex items-center space-x-1.5">
                            <i class="fa-regular fa-envelope text-gray-500"></i>
                            <span><?= esc($email) ?></span>
                        </p>
                    </div>
                </div>

                <!-- Portal Role Badge -->
                <div class="sm:text-right shrink-0">
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-gray-500">Access Level</span>
                    <span class="inline-flex items-center space-x-1.5 mt-1 text-xs font-semibold text-amber-400">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>System Administrator</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Account Information Grid -->
        <div class="p-6 sm:p-8">
            <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-500 mb-5">Account Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-900/60 border border-gray-700/60 rounded-xl p-4">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">
                        <i class="fa-regular fa-user text-gray-500"></i>
                        <span>Full Name</span>
                    </div>
                    <p class="text-sm font-semibold text-white"><?= esc($name) ?></p>
                </div>

                <div class="bg-gray-900/60 border border-gray-700/60 rounded-xl p-4">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">
                        <i class="fa-regular fa-envelope text-gray-500"></i>
                        <span>Email Address</span>
                    </div>
                    <p class="text-sm font-semibold text-white"><?= esc($email) ?></p>
                </div>

                <div class="bg-gray-900/60 border border-gray-700/60 rounded-xl p-4">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">
                        <i class="fa-solid fa-shield-halved text-gray-500"></i>
                        <span>System Role</span>
                    </div>
                    <p class="text-sm font-semibold text-amber-400 flex items-center">
                        <i class="fa-solid fa-shield-halved mr-1.5 text-xs"></i> System Administrator
                    </p>
                </div>

                <div class="bg-gray-900/60 border border-gray-700/60 rounded-xl p-4">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">
                        <i class="fa-regular fa-circle-check text-gray-500"></i>
                        <span>Account Status</span>
                    </div>
                    <p class="text-sm font-semibold text-emerald-400 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2"></span> Active & Verified
                    </p>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- Modal Edit Profile Admin -->
<div id="adminEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm hidden p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 bg-gray-800/80 border-b border-gray-700">
            <div>
                <h3 class="text-base font-bold text-white">Edit Admin Profile</h3>
                <p class="text-[11px] text-gray-400 mt-0.5">Update your administrator name and email address.</p>
            </div>
            <button type="button" onclick="toggleAdminEditModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="<?= site_url('/profile/update') ?>" method="post" class="p-6 space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase tracking-wider mb-1.5">Full Name</label>
                <input type="text" name="name" value="<?= esc($name) ?>" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase tracking-wider mb-1.5">Email Address</label>
                <input type="email" name="email" value="<?= esc($email) ?>" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="toggleAdminEditModal()"
                        class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-300 bg-gray-700 hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-5 py-2 rounded-xl shadow transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleAdminEditModal() {
        const modal = document.getElementById('adminEditModal');
        modal.classList.toggle('hidden');
    }

    <?php if (session()->getFlashdata('errors')): ?>
        document.addEventListener("DOMContentLoaded", function() {
            toggleAdminEditModal();
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>