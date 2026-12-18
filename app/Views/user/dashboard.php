<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>Student Portal - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $userName     = session()->get('name') ?? 'Student';
    $fineRate     = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00;
    $graceHours   = defined('PICKUP_GRACE_HOURS') ? constant('PICKUP_GRACE_HOURS') : 2;

    // Fallback selamat jika controller belum menghantar data statistik
    $statPending  = (int)($stats['pending'] ?? 0);
    $statApproved = (int)($stats['approved'] ?? 0);
    $statBorrowed = (int)($stats['borrowed'] ?? 0);
    $statFine     = (float)($stats['unpaid_fine'] ?? 0.00);
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full space-y-6">

    <!-- Executive Hero Banner -->
    <section class="relative overflow-hidden bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/40 via-slate-900/20 to-transparent pointer-events-none"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center space-x-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-blue-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                    <span>Campus Equipment Portal &bull; <?= date('d M Y') ?></span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-white tracking-tight">
                    Welcome back, <?= esc($userName) ?>
                </h1>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Reserve laboratory apparatus, academic equipment, and sports gear seamlessly. Track approval status, retrieve pickup QR passes, and monitor return deadlines from one place.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="<?= site_url('/equipment') ?>"
                   class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-lg text-xs font-semibold shadow-sm transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Explore Catalog</span>
                </a>
                <a href="<?= site_url('/booking/history') ?>"
                   class="inline-flex items-center space-x-2 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-5 py-2.5 rounded-lg text-xs font-semibold transition">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>My Bookings</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Status Overview (4 Metric Cards) -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-slate-900/90 border border-slate-800 rounded-xl p-4 sm:p-5 flex items-center justify-between hover:border-slate-700 transition">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pending Review</p>
                <p class="text-2xl font-semibold text-white mt-1"><?= $statPending ?></p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-xl p-4 sm:p-5 flex items-center justify-between hover:border-slate-700 transition">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ready for Pickup</p>
                <p class="text-2xl font-semibold text-white mt-1"><?= $statApproved ?></p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center">
                <i class="fa-solid fa-qrcode"></i>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-xl p-4 sm:p-5 flex items-center justify-between hover:border-slate-700 transition">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Active Loans</p>
                <p class="text-2xl font-semibold text-white mt-1"><?= $statBorrowed ?></p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 flex items-center justify-center">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-xl p-4 sm:p-5 flex items-center justify-between hover:border-slate-700 transition">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Unpaid Fines</p>
                <p class="text-2xl font-semibold <?= $statFine > 0 ? 'text-rose-400' : 'text-emerald-400' ?> mt-1">
                    RM <?= number_format($statFine, 2) ?>
                </p>
            </div>
            <div class="w-10 h-10 rounded-lg <?= $statFine > 0 ? 'bg-rose-500/10 border-rose-500/20 text-rose-400' : 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' ?> border flex items-center justify-center">
                <i class="fa-solid <?= $statFine > 0 ? 'fa-triangle-exclamation' : 'fa-circle-check' ?>"></i>
            </div>
        </div>
    </section>

    <!-- Primary Action Cards (3-Column Grid) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Browse Inventory -->
        <a href="<?= site_url('/equipment') ?>"
           class="group bg-slate-900/90 border border-slate-800 hover:border-blue-500/50 rounded-xl p-6 flex flex-col justify-between transition shadow-sm hover:shadow-lg">
            <div>
                <div class="w-11 h-11 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center text-lg mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <h2 class="text-base font-semibold text-white">Browse Inventory</h2>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Browse laboratory apparatus and sports equipment catalogs with real-time stock availability before submitting a request.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs">
                <span class="inline-flex items-center space-x-1.5 px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[11px] font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Live Stock</span>
                </span>
                <span class="font-semibold text-blue-400 group-hover:translate-x-1 transition">
                    View Items <i class="fa-solid fa-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- My Bookings -->
        <a href="<?= site_url('/booking/history') ?>"
           class="group bg-slate-900/90 border border-slate-800 hover:border-amber-500/50 rounded-xl p-6 flex flex-col justify-between transition shadow-sm hover:shadow-lg">
            <div>
                <div class="w-11 h-11 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-lg mb-4 group-hover:scale-105 transition">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h2 class="text-base font-semibold text-white">My Bookings</h2>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Check the status of your equipment loan requests, display pickup QR passes at the counter, and track return deadlines.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-xs">
                <span class="text-slate-400 text-[11px] font-medium">Active & Past Records</span>
                <span class="font-semibold text-amber-400 group-hover:translate-x-1 transition">
                    View History <i class="fa-solid fa-arrow-right ml-1"></i>
                </span>
            </div>
        </a>

        <!-- Borrowing Policy -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-xl p-6 flex flex-col justify-between shadow-sm">
            <div>
                <div class="w-11 h-11 rounded-lg bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center text-lg mb-4">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2 class="text-base font-semibold text-white">Borrowing Policy</h2>
                <ul class="text-xs text-slate-400 mt-2 space-y-2 leading-relaxed">
                    <li class="flex items-start space-x-2">
                        <i class="fa-solid fa-check text-purple-400 mt-0.5 text-[10px]"></i>
                        <span>Collect approved items within <strong class="text-slate-200"><?= $graceHours ?> hours</strong> of your start time.</span>
                    </li>
                    <li class="flex items-start space-x-2">
                        <i class="fa-solid fa-check text-purple-400 mt-0.5 text-[10px]"></i>
                        <span>Late returns incur an automatic fine of <strong class="text-slate-200">RM <?= number_format($fineRate, 2) ?>/day</strong>.</span>
                    </li>
                </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 uppercase tracking-wider font-semibold">Loan Duration</span>
                <span class="font-semibold text-slate-200">1 Hour &ndash; 14 Days</span>
            </div>
        </div>
    </section>

    <!-- How It Works (Clean 3-Step Workflow Guide) -->
    <section class="bg-slate-900/70 border border-slate-800 rounded-xl p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Equipment Loan Workflow</h3>
            <a href="<?= site_url('/profile') ?>" class="text-[11px] font-semibold text-slate-400 hover:text-white transition">
                Manage Profile <i class="fa-solid fa-chevron-right ml-1 text-[9px]"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="flex items-start space-x-3">
                <span class="w-6 h-6 rounded-full bg-slate-800 border border-slate-700 text-blue-400 font-semibold flex items-center justify-center shrink-0 text-[11px]">1</span>
                <div>
                    <p class="font-semibold text-slate-200">Submit Request</p>
                    <p class="text-slate-400 mt-0.5">Select equipment, quantity, and time slot from the live catalog.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <span class="w-6 h-6 rounded-full bg-slate-800 border border-slate-700 text-purple-400 font-semibold flex items-center justify-center shrink-0 text-[11px]">2</span>
                <div>
                    <p class="font-semibold text-slate-200">Approve & Pickup QR</p>
                    <p class="text-slate-400 mt-0.5">Once approved, present your QR code or Unique Pickup ID at the counter.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <span class="w-6 h-6 rounded-full bg-slate-800 border border-slate-700 text-emerald-400 font-semibold flex items-center justify-center shrink-0 text-[11px]">3</span>
                <div>
                    <p class="font-semibold text-slate-200">Return On Time</p>
                    <p class="text-slate-400 mt-0.5">Hand over equipment before the deadline to avoid late penalties.</p>
                </div>
            </div>
        </div>
    </section>

</main>
<?= $this->endSection() ?>