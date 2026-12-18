<?= $this->extend('layouts/user_layout') ?>

<?= $this->section('title') ?>My Bookings - UniEquip<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $fineRate = defined('LATE_FINE_PER_DAY') ? constant('LATE_FINE_PER_DAY') : 5.00; ?>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">My Booking Requests</h2>
            <p class="text-gray-400 text-sm mt-1">Observe the status of your equipment loan applications.</p>
        </div>
        <a href="<?= site_url('/equipment') ?>" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-xl text-xs font-semibold transition">
            + New Booking
        </a>
    </div>

    <div class="bg-gray-800/90 border border-gray-700 rounded-2xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="bg-gray-700 text-gray-200 uppercase text-xs">
                    <tr>
                        <th class="py-3.5 px-6">#</th>
                        <th class="py-3.5 px-6">Equipment</th>
                        <th class="py-3.5 px-6">Category</th>
                        <th class="py-3.5 px-6 text-center">Quantity</th>
                        <th class="py-3.5 px-6">Loan Schedule</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php if (!empty($bookings) && is_array($bookings)): ?>
                        <?php $i = 1; foreach ($bookings as $b): ?>
                            <?php 
                                $statusLower = strtolower(trim($b['status'] ?? '')); 
                                $isOverdue   = $b['is_overdue'] ?? false;
                                $fineAmount  = (float)($b['fine_amount'] ?? 0);
                                $fineStatus  = strtolower(trim($b['fine_status'] ?? 'none'));
                            ?>
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="py-4 px-6 text-gray-400 text-xs"><?= $i++ ?></td>
                                <td class="py-4 px-6 font-semibold text-white"><?= esc($b['equipment_name'] ?? '-') ?></td>
                                <td class="py-4 px-6">
                                    <span class="bg-gray-700 px-2.5 py-0.5 rounded text-xs border border-gray-600">
                                        <?= esc($b['equipment_category'] ?? $b['category'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center font-bold text-amber-400"><?= esc($b['quantity']) ?></td>
                                <td class="py-4 px-6 text-xs text-gray-300">
                                    <div><i class="fa-solid fa-play text-emerald-400 mr-1 text-[10px]"></i> <?= date('d M Y, h:i A', strtotime($b['start_time'])) ?></div>
                                    <div class="text-gray-400 mt-1"><i class="fa-solid fa-stop text-rose-400 mr-1 text-[10px]"></i> <?= date('d M Y, h:i A', strtotime($b['end_time'])) ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if ($statusLower === 'approved'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-300 border border-emerald-800">
                                            Approved
                                        </span>
                                        <div class="text-[10px] text-amber-400 mt-1 font-semibold"><i class="fa-solid fa-hourglass-half mr-1"></i>Awaiting Pickup</div>
                                    <?php elseif ($statusLower === 'borrowed'): ?>
                                        <?php if ($isOverdue): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-950 text-rose-300 border border-rose-800 animate-pulse">
                                                Overdue (<?= $b['live_late_days'] ?>d)
                                            </span>
                                            <div class="text-[10px] text-rose-400 mt-1 font-bold">Est. Fine: RM <?= number_format($b['live_fine_amount'], 2) ?></div>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-950 text-cyan-300 border border-cyan-800">
                                                Borrowed
                                            </span>
                                            <div class="text-[10px] text-gray-400 mt-1">In Use</div>
                                        <?php endif; ?>
                                    <?php elseif ($statusLower === 'returned'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-950 text-blue-300 border border-blue-800">
                                            Returned
                                        </span>
                                        <?php if ($fineAmount > 0): ?>
                                            <div class="mt-2 inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-lg text-[10px] font-semibold
                                                <?= $fineStatus === 'paid'
                                                    ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'
                                                    : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' ?>">
                                                <i class="fa-solid <?= $fineStatus === 'paid' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
                                                <span>
                                                    Fine: RM <?= number_format($fineAmount, 2) ?>
                                                    (<?= $fineStatus === 'paid' ? 'Paid' : 'Unpaid - Pay at Counter' ?>)
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif ($statusLower === 'rejected'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-950 text-rose-300 border border-rose-800">
                                            Rejected
                                        </span>
                                    <?php elseif ($statusLower === 'cancelled'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-700 text-gray-300 border border-gray-600">
                                            Cancelled
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-950 text-amber-300 border border-amber-800">
                                            Pending Review
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- Pickup QR & Unique ID Button -->
                                        <?php if ($statusLower === 'approved' && !empty($b['qr_token'])): ?>
                                            <button type="button" onclick="showQrModal('<?= esc($b['qr_token']) ?>', '<?= esc($b['equipment_name'], 'js') ?>')" 
                                                    class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-purple-600 hover:bg-purple-500 text-white shadow transition">
                                                <i class="fa-solid fa-qrcode"></i>
                                                <span>Pickup QR</span>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Return Button (Active only when Borrowed) -->
                                        <?php if ($statusLower === 'borrowed'): ?>
                                            <button type="button" onclick="openReturnModal('<?= $b['id'] ?>', '<?= esc($b['equipment_name'], 'js') ?>', <?= $b['quantity'] ?>)" 
                                                    class="inline-flex items-center space-x-1 bg-blue-600 hover:bg-blue-500 text-white font-semibold px-3 py-1.5 rounded-lg transition text-xs shadow">
                                                <i class="fa-solid fa-rotate-left"></i>
                                                <span>Return</span>
                                            </button>
                                        <?php endif; ?>

                                        <!-- Cancel Button (Active only when Pending) -->
                                        <?php if ($statusLower === 'pending' || $statusLower === 'pending review'): ?>
                                            <form id="cancel-form-<?= $b['id'] ?>" action="<?= site_url('/booking/cancel/' . $b['id']) ?>" method="post" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="button" onclick="confirmCancelBooking(<?= $b['id'] ?>)" 
                                                        class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white border border-rose-500/20 transition">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    <span>Cancel</span>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if (!in_array($statusLower, ['pending', 'pending review', 'approved', 'borrowed'])): ?>
                                            <span class="text-gray-500 text-xs italic">-</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                <i class="fa-solid fa-calendar-xmark text-4xl text-gray-600 mb-2"></i>
                                <p class="text-sm">No active booking records found.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Student Pickup QR & Unique ID Modal -->
<div id="qrModal" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl max-w-sm w-full p-6 text-center shadow-2xl relative">
        <button type="button" onclick="closeQrModal()" class="absolute top-4 right-4 text-gray-400 hover:text-white transition">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-purple-600/20 text-purple-400 mb-3 text-xl">
            <i class="fa-solid fa-qrcode"></i>
        </div>
        <h3 class="text-base font-bold text-white mb-1">Pickup Verification Pass</h3>
        <p id="qrItemName" class="text-xs text-gray-400 mb-4"></p>
        
        <!-- Dynamic QR Code Image -->
        <div class="bg-white p-3.5 rounded-xl inline-block shadow-inner mb-3">
            <img id="qrImageElement" src="" alt="Pickup QR Code" class="w-44 h-44 mx-auto">
        </div>

        <!-- Human-Friendly Unique Pickup ID + Copy Button -->
        <div class="bg-gray-900/90 border border-gray-700 rounded-xl p-3 mb-4">
            <span class="block text-[10px] uppercase tracking-wider text-gray-400 mb-1">Unique Pickup ID</span>
            <div class="flex items-center justify-center space-x-2">
                <code id="qrUniqueCodeText" class="text-base font-mono font-bold text-purple-400 tracking-widest"></code>
                <button type="button" onclick="copyUniqueCode()" id="copyCodeBtn"
                        class="px-2.5 py-1 rounded-lg bg-gray-800 hover:bg-gray-700 border border-gray-600 text-[11px] font-semibold text-gray-200 transition flex items-center space-x-1"
                        title="Copy Unique ID">
                    <i class="fa-regular fa-copy"></i>
                    <span>Copy</span>
                </button>
            </div>
        </div>
        
        <p class="text-[11px] text-gray-400 leading-relaxed">
            Present this QR code to staff for scanning, or provide the <strong class="text-gray-200">Unique Pickup ID</strong> above at the counter.
        </p>

        <div class="mt-4 pt-3 border-t border-gray-700">
            <button type="button" onclick="closeQrModal()" class="w-full bg-gray-700 hover:bg-gray-600 text-white text-xs font-semibold py-2.5 rounded-xl transition">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Return Confirmation Modal -->
<div id="returnModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
            <h3 class="text-base font-bold text-white flex items-center space-x-2">
                <i class="fa-solid fa-rotate-left text-blue-500"></i>
                <span>Confirm Equipment Return</span>
            </h3>
            <button type="button" onclick="closeReturnModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="<?= site_url('/booking/returnItem') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="booking_id" id="returnBookingId">

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-300 mb-1">Equipment Name</label>
                <input type="text" id="returnEquipmentName" disabled class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-400">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-300 mb-1">Quantity Returned</label>
                <input type="number" id="returnQuantity" disabled class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-xs text-gray-400">
            </div>

            <p class="text-xs text-gray-400 leading-relaxed">
                Ensure the physical equipment has been handed over to the counter staff in good condition. Late penalties (RM <?= number_format($fineRate, 2) ?>/day) will be calculated automatically if returned past the scheduled end time.
            </p>

            <div class="pt-3 border-t border-gray-700 flex justify-end space-x-2">
                <button type="button" onclick="closeReturnModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-300 bg-gray-700 hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-500 transition shadow">
                    Confirm Return
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function showQrModal(token, itemName) {
        document.getElementById('qrItemName').textContent = itemName;
        document.getElementById('qrUniqueCodeText').textContent = token;
        document.getElementById('qrImageElement').src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(token);
        document.getElementById('qrModal').classList.remove('hidden');
    }

    function copyUniqueCode() {
        const codeText = document.getElementById('qrUniqueCodeText').textContent;
        const btn = document.getElementById('copyCodeBtn');

        navigator.clipboard.writeText(codeText).then(() => {
            btn.innerHTML = '<i class="fa-solid fa-check text-emerald-400"></i><span class="text-emerald-400">Copied</span>';
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-regular fa-copy"></i><span>Copy</span>';
            }, 2000);
        });
    }

    function closeQrModal() {
        document.getElementById('qrModal').classList.add('hidden');
    }

    function openReturnModal(id, name, qty) {
        document.getElementById('returnBookingId').value = id;
        document.getElementById('returnEquipmentName').value = name;
        document.getElementById('returnQuantity').value = qty;
        document.getElementById('returnModal').classList.remove('hidden');
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
    }

    function confirmCancelBooking(bookingId) {
        Swal.fire({
            title: 'Cancel Booking?',
            text: "This reservation will be cancelled and reserved units returned to the catalog immediately.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Yes, Cancel It',
            cancelButtonText: 'Keep Booking',
            background: '#1f2937',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-form-' + bookingId).submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>