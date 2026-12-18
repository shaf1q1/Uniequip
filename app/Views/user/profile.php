<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>Student Profile - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $user       = isset($user) && is_array($user) ? $user : [];
    $userName   = $user['name'] ?? session()->get('name') ?? 'Student';
    $userEmail  = $user['email'] ?? session()->get('email') ?? '-';
    $userPhone  = !empty($user['phone']) ? $user['phone'] : null;
    $userIc     = !empty($user['ic_number'] ?? $user['student_id'] ?? '') ? ($user['ic_number'] ?? $user['student_id']) : null;
    $userRole   = ucfirst(strtolower($user['role'] ?? session()->get('role') ?? 'student'));
    $initials   = strtoupper(substr(trim($userName), 0, 1));
    $avatarUrl  = (!empty($user['avatar']) && is_file(FCPATH . 'uploads/avatars/' . $user['avatar']))
        ? base_url('uploads/avatars/' . $user['avatar'])
        : null;
    $isComplete = ($userPhone && $userIc);
?>

<main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 w-full">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-8 border-b border-slate-800">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-blue-400 mb-1">Account Management</p>
            <h1 class="text-2xl font-semibold text-white tracking-tight">Student Profile</h1>
            <p class="text-sm text-slate-400 mt-1">Manage your institutional identity, contact details, and portal verification status.</p>
        </div>
        <div class="flex items-center space-x-3">
            <button type="button" onclick="openEditProfileModal()"
                    class="inline-flex items-center space-x-2 bg-slate-100 hover:bg-white text-slate-900 px-4 py-2 rounded-lg text-xs font-semibold shadow-sm transition">
                <i class="fa-regular fa-pen-to-square"></i>
                <span>Edit Profile</span>
            </button>
        </div>
    </div>

    <!-- Main Corporate Profile Card -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-xl shadow-xl overflow-hidden">

        <!-- Subtle Executive Banner -->
        <div class="relative px-6 sm:px-8 py-6 bg-gradient-to-r from-slate-800 via-slate-800/90 to-slate-900 border-b border-slate-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                <div class="flex items-center space-x-4">
                    <!-- Avatar Photo or Clean Monogram Fallback -->
                    <div class="w-16 h-16 rounded-xl bg-slate-950 border border-slate-700 flex items-center justify-center shadow-inner shrink-0 overflow-hidden">
                        <?php if ($avatarUrl): ?>
                            <img src="<?= esc($avatarUrl) ?>" alt="Profile Picture" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="text-2xl font-semibold text-blue-400"><?= esc($initials) ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-lg font-semibold text-white tracking-wide uppercase"><?= esc($userName) ?></h2>
                            <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>Active & Verified</span>
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 flex items-center space-x-2">
                            <i class="fa-regular fa-envelope text-slate-500"></i>
                            <span><?= esc($userEmail) ?></span>
                        </p>
                    </div>
                </div>

                <!-- Portal Role Badge -->
                <div class="sm:text-right shrink-0">
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-slate-500">Portal Access</span>
                    <span class="inline-flex items-center space-x-1.5 mt-1 text-xs font-semibold text-slate-200">
                        <i class="fa-solid fa-shield-halved text-blue-400"></i>
                        <span><?= esc($userRole) ?> Account</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Profile Completion Notice (Only shows if Phone or IC is missing) -->
        <?php if (!$isComplete): ?>
            <div class="px-6 sm:px-8 py-3.5 bg-amber-500/5 border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center space-x-2.5 text-xs text-amber-300">
                    <i class="fa-solid fa-circle-info text-amber-400"></i>
                    <span>Your profile is incomplete. Please add your <strong>Phone Number</strong> and <strong>IC / Student ID</strong> for equipment checkout verification.</span>
                </div>
                <button type="button" onclick="openEditProfileModal()"
                        class="text-[11px] font-semibold text-amber-400 hover:text-amber-300 underline underline-offset-4 shrink-0 text-left sm:text-right">
                    Complete now
                </button>
            </div>
        <?php endif; ?>

        <!-- Structured Information Grid -->
        <div class="p-6 sm:p-8">
            <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-500 mb-5">Personal & Institutional Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                <!-- Full Name -->
                <div class="pb-4 border-b border-slate-800/80">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-regular fa-user text-slate-500 w-3.5"></i>
                        <span>Full Name</span>
                    </div>
                    <p class="text-sm font-medium text-slate-100"><?= esc($userName) ?></p>
                </div>

                <!-- Email Address -->
                <div class="pb-4 border-b border-slate-800/80">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-regular fa-envelope text-slate-500 w-3.5"></i>
                        <span>Email Address</span>
                    </div>
                    <p class="text-sm font-medium text-slate-100"><?= esc($userEmail) ?></p>
                </div>

                <!-- Phone Number -->
                <div class="pb-4 border-b border-slate-800/80">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-solid fa-phone text-slate-500 w-3.5"></i>
                        <span>Phone Number</span>
                    </div>
                    <?php if ($userPhone): ?>
                        <p class="text-sm font-medium text-slate-100"><?= esc($userPhone) ?></p>
                    <?php else: ?>
                        <p class="text-sm text-slate-500 italic">Not provided yet</p>
                    <?php endif; ?>
                </div>

                <!-- IC Number / Student ID -->
                <div class="pb-4 border-b border-slate-800/80">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-regular fa-id-card text-slate-500 w-3.5"></i>
                        <span>IC Number / Student ID</span>
                    </div>
                    <?php if ($userIc): ?>
                        <p class="text-sm font-medium text-slate-100 font-mono"><?= esc($userIc) ?></p>
                    <?php else: ?>
                        <p class="text-sm text-slate-500 italic">Not provided yet</p>
                    <?php endif; ?>
                </div>

                <!-- System Role -->
                <div class="pb-2">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-solid fa-shield-halved text-slate-500 w-3.5"></i>
                        <span>System Role</span>
                    </div>
                    <p class="text-sm font-medium text-emerald-400">Student Portal User</p>
                </div>

                <!-- Account Status -->
                <div class="pb-2">
                    <div class="flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                        <i class="fa-solid fa-circle-check text-slate-500 w-3.5"></i>
                        <span>Account Status</span>
                    </div>
                    <p class="text-sm font-medium text-blue-400">Active & Verified</p>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- Edit Profile Modal -->
<div id="editProfileModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-slate-900 border border-slate-800 rounded-xl max-w-md w-full shadow-2xl overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 bg-slate-800/60 border-b border-slate-800">
            <div>
                <h3 class="text-sm font-semibold text-white">Update Profile Information</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Ensure your contact details are accurate for booking notifications.</p>
            </div>
            <button type="button" onclick="closeEditProfileModal()" class="text-slate-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="<?= site_url('/profile/update') ?>" method="post" enctype="multipart/form-data" class="p-6 space-y-4">
            <?= csrf_field() ?>

            <!-- Profile Photo Upload with Live Preview -->
            <div class="flex items-center space-x-4 pb-3 border-b border-slate-800">
                <div class="w-14 h-14 rounded-xl bg-slate-950 border border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
                    <img id="avatarPreview" src="<?= esc($avatarUrl ?? '') ?>" alt="Preview"
                         class="w-full h-full object-cover <?= $avatarUrl ? '' : 'hidden' ?>">
                    <span id="avatarFallback" class="text-xl font-semibold text-blue-400 <?= $avatarUrl ? 'hidden' : '' ?>">
                        <?= esc($initials) ?>
                    </span>
                </div>
                <div class="flex-1">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mb-1">Profile Photo</label>
                    <input type="file" name="avatar" id="avatarInput" accept="image/png, image/jpeg, image/webp"
                           onchange="previewAvatar(event)"
                           class="block w-full text-[11px] text-slate-400
                                  file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0
                                  file:text-[11px] file:font-semibold file:bg-slate-800 file:text-slate-200
                                  hover:file:bg-slate-700 cursor-pointer">
                    <p class="text-[10px] text-slate-500 mt-1">JPG, PNG, or WebP. Max 2MB.</p>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Full Name</label>
                <input type="text" name="name" value="<?= esc($userName) ?>" required
                       class="w-full bg-slate-950 border border-slate-700 focus:border-blue-500 rounded-lg px-3.5 py-2.5 text-sm text-white outline-none transition">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address</label>
                <input type="email" name="email" value="<?= esc($userEmail) ?>" required
                       class="w-full bg-slate-950 border border-slate-700 focus:border-blue-500 rounded-lg px-3.5 py-2.5 text-sm text-white outline-none transition">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Phone Number</label>
                <input type="text" name="phone" value="<?= esc($userPhone ?? '') ?>" placeholder="e.g. 012-3456789"
                       class="w-full bg-slate-950 border border-slate-700 focus:border-blue-500 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-slate-600 outline-none transition">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mb-1.5">IC Number / Student ID</label>
                <input type="text" name="ic_number" value="<?= esc($userIc ?? '') ?>" placeholder="e.g. 2024123456"
                       class="w-full bg-slate-950 border border-slate-700 focus:border-blue-500 rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-slate-600 outline-none transition">
            </div>

            <div class="pt-4 border-t border-slate-800 flex justify-end space-x-2.5">
                <button type="button" onclick="closeEditProfileModal()"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-900 bg-slate-100 hover:bg-white transition shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditProfileModal() {
        document.getElementById('editProfileModal').classList.remove('hidden');
    }

    function closeEditProfileModal() {
        document.getElementById('editProfileModal').classList.add('hidden');
    }

    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;

        const preview  = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        fallback.classList.add('hidden');
    }
</script>
<?= $this->endSection() ?>