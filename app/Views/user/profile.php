<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>User Profile - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    // Utamakan data dari database ($user), jika tiada baru guna session
    $name     = $user['name'] ?? session()->get('name') ?? 'Student';
    $email    = $user['email'] ?? session()->get('email') ?? '-';
    $phone    = $user['phone'] ?? session()->get('phone') ?? '';
    $icNumber = $user['ic_number'] ?? session()->get('ic_number') ?? '';
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    
    <!-- Header Halaman & Butang Buka Modal Edit -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Student Profile</h1>
            <p class="text-gray-400 text-xs mt-1">Manage your account information and credentials.</p>
        </div>
        <button onclick="toggleEditModal()" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow transition flex items-center space-x-2">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Profile</span>
        </button>
    </div>

    <!-- Kad Maklumat Profil -->
    <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 flex items-center space-x-4">
            <div class="w-20 h-20 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-white text-3xl font-bold shadow-inner">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white"><?= esc($name) ?></h2>
                <p class="text-blue-100 text-xs mt-0.5"><i class="fa-solid fa-envelope mr-1.5"></i><?= esc($email) ?></p>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Full Name</span>
                    <p class="text-sm font-semibold text-white mt-1"><?= esc($name) ?></p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Email Address</span>
                    <p class="text-sm font-semibold text-white mt-1"><?= esc($email) ?></p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Phone Number</span>
                    <p class="text-sm font-semibold text-white mt-1">
                        <?= !empty($phone) ? esc($phone) : '<span class="text-gray-400 font-normal">Not provided yet</span>' ?>
                    </p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">IC Number / Student ID</span>
                    <p class="text-sm font-semibold text-white mt-1">
                        <?= !empty($icNumber) ? esc($icNumber) : '<span class="text-gray-400 font-normal">Not provided yet</span>' ?>
                    </p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">System Role</span>
                    <p class="text-sm font-semibold text-emerald-400 mt-1 flex items-center">
                        <i class="fa-solid fa-shield-halved mr-1.5"></i> Student Portal User
                    </p>
                </div>
                <div class="bg-gray-900/50 border border-gray-700/60 rounded-xl p-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Account Status</span>
                    <p class="text-sm font-semibold text-blue-400 mt-1 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse mr-1.5"></span> Active & Verified
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Edit Profile -->
<div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm hidden">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden p-6 space-y-6 m-4">
        <div class="flex justify-between items-center border-b border-gray-700 pb-4">
            <h3 class="text-lg font-bold text-white">Edit Profile</h3>
            <button onclick="toggleEditModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="<?= site_url('/profile/update') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">Full Name</label>
                <input type="text" name="name" value="<?= esc($name) ?>" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" value="<?= esc($email) ?>" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">Phone Number</label>
                <input type="text" name="phone" value="<?= esc($phone) ?>" placeholder="e.g. 0123456789" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 uppercase tracking-wider mb-2">IC Number / MyKad</label>
                <input type="text" name="ic_number" value="<?= esc($icNumber) ?>" placeholder="e.g. 020101011234" required 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-blue-500 transition">
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-700">
                <button type="button" onclick="toggleEditModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-300 hover:bg-gray-700 transition">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.toggle('hidden');
    }

    <?php if (session()->getFlashdata('errors')): ?>
        document.addEventListener("DOMContentLoaded", function() {
            toggleEditModal();
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>